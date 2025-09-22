<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Ventas;
use App\Models\PagosTienda;
use App\Models\Cajas;
use App\Models\Ajustes;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Exceptions\MPApiException;

class PagoMPController extends Controller
{
    public function __construct()
    {
        // Configura el Access Token desde .env
        MercadoPagoConfig::setAccessToken(env('MP_ACCESS_TOKEN'));
        Log::info('MP token length', ['len' => strlen((string) env('MP_ACCESS_TOKEN'))]);
    }

    /**
     * Crear preferencia y redirigir a Checkout Pro
     */
    public function crearPreferencia(Request $request, $ventaId)
    {
        $venta = Ventas::with('CLIENTE')->findOrFail($ventaId);

        // Si total <= 0, no mandes a MP
        if ((float) ($venta->total ?? 0) <= 0) {
            $venta->update(['estado' => 'approved', 'mp_paid_at' => Carbon::now()]);
            return $this->redirResumen($venta->id)->with('ok', 'Venta sin cobro.');
        }

        $cliente      = $venta->CLIENTE;
        $notifyUrlEnv = trim((string) env('MP_WEBHOOK_URL')); // vacío en local si no usas ngrok

        // Payload mínimo y válido
        $payload = [
            'items' => [[
                'title'       => 'Compra #' . $venta->id,
                'quantity'    => 1,
                'unit_price'  => (float) max(1, $venta->total), // evita 0.00 en test
                'currency_id' => 'MXN',
            ]],
            'payer' => [
                'name'  => $cliente->nombre ?? 'Cliente',
                'email' => $cliente->email ?: 'test_user@example.com',
            ],
            'back_urls' => [
                'success' => route('mp.success',  $venta->id),
                'failure' => route('mp.failure', $venta->id),
                'pending' => route('mp.pending', $venta->id),
            ],
            // En local, mejor sin auto_return para permitir ver la pantalla de MP
            // 'auto_return' => 'approved',
            'metadata'           => ['venta_id' => $venta->id],
            'external_reference' => (string) $venta->id,
        ];

        // Solo agrega notification_url si tienes URL pública HTTPS en .env
        if ($notifyUrlEnv !== '' && Str::startsWith($notifyUrlEnv, 'http')) {
            $payload['notification_url'] = $notifyUrlEnv; // no se enviará si está vacío
        }

        Log::info('MP payload', [
            'venta_id'    => $venta->id,
            'has_webhook' => array_key_exists('notification_url', $payload),
            'unit_price'  => $payload['items'][0]['unit_price'],
        ]);

        $client = new PreferenceClient();

        try {
            $pref = $client->create($payload);

            // Guarda referencia y marca pending (success o webhook actualizarán luego)
            $venta->update([
                'mp_preference_id' => $pref->id ?? null,
                'estado'           => 'pending',
            ]);

            return redirect()->away($pref->init_point);

        } catch (MPApiException $e) {
            $status  = optional($e->getApiResponse())->getStatusCode();
            $content = optional($e->getApiResponse())->getContent();

            Log::error('MP create preference failed', [
                'venta_id' => $venta->id,
                'status'   => $status,
                'response' => $content,
                'message'  => $e->getMessage(),
            ]);

            // En desarrollo: devuelve info útil
            return response()->json([
                'error'    => 'Mercado Pago API error',
                'status'   => $status,
                'response' => $content,
                'message'  => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Webhook de Mercado Pago (opcional; cuando uses ngrok/URL pública)
     * Idempotente con mp_payment_id en pagos_tienda.
     */
    public function webhook(Request $request)
    {
        // MP puede mandar {type:"payment"} o {action:"payment.created"} con data.id
        // y también el estilo query ?topic=payment&id=...
        $type      = $request->input('type') ?? $request->input('action');
        $data      = $request->input('data') ?? [];
        $topic     = $request->query('topic') ?? $request->query('type') ?? $type;
        $paymentId = $request->query('id') ?? ($data['id'] ?? null);

        Log::info('MP webhook', [
            'type' => $type,
            'topic' => $topic,
            'query' => $request->query(),
            'body' => $request->all()
        ]);

        if (!$topic || !str_contains((string)$topic, 'payment') || !$paymentId) {
            return response()->json(['ok' => true]);
        }

        try {
            $payClient = new PaymentClient();
            $payment   = $payClient->get((string)$paymentId);
        } catch (\Throwable $e) {
            Log::error('MP webhook get payment failed', ['payment_id' => $paymentId, 'err' => $e->getMessage()]);
            return response()->json(['ok' => true]);
        }

        // Obtener venta_id por metadata o por external_reference como fallback
        $ventaId = $payment->metadata->venta_id ?? $payment->external_reference ?? null;
        if (!$ventaId) return response()->json(['ok' => true]);

        $venta = Ventas::find($ventaId);
        if (!$venta) return response()->json(['ok' => true]);

        $alreadySame = ($venta->mp_payment_id === (string)$paymentId) && ($venta->estado === $payment->status);
        if (!$alreadySame) {
            $venta->update([
                'mp_payment_id'    => (string)$paymentId,
                'estado'           => $payment->status,        // approved|pending|rejected|in_process...
                'mp_status_detail' => $payment->status_detail, // ej. accredited
                'mp_paid_at'       => $payment->status === 'approved' ? Carbon::now() : null,
            ]);
        }

        if ($payment->status === 'approved') {
            $monto = (float) ($payment->transaction_amount ?? $venta->total ?? 0);

            if ($monto > 0) {
                // Idempotencia fuerte con mp_payment_id único
                $pago = PagosTienda::firstOrCreate(
                    ['mp_payment_id' => (string)$paymentId],
                    [
                        'id_venta'    => $venta->id,
                        'descripcion' => 'Pago Mercado Pago (' . ($payment->payment_method_id ?? 'mp') . ')',
                        'total'       => $monto,
                    ]
                );

                if ($pago->wasRecentlyCreated) {
                    $this->sumarEnCaja($monto);
                } else {
                    Log::info('Pago ya registrado, no se duplica Caja (webhook)', ['payment_id' => (string)$paymentId]);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Retorno SUCCESS: flujo sin webhook → aquí reflejamos todo.
     * Valida en MP, marca venta, registra PagosTienda con mp_payment_id único y suma a Caja SOLO si es nuevo.
     */
    public function success(Request $r, $ventaId)
    {
        Log::info('MP success (sin webhook)', ['venta_id' => $ventaId, 'query' => $r->query()]);

        $paymentId = $r->query('payment_id') ?? $r->query('collection_id') ?? $r->query('collectionId');

        $venta = Ventas::find($ventaId);
        if (!$venta) {
            return $this->redirResumen($ventaId)->with('error', 'Venta no encontrada.');
        }

        if (!$paymentId) {
            // Sin ID no podemos confirmar: dejamos pendiente
            $venta->update(['estado' => 'pending']);
            return $this->redirResumen($ventaId)->with('info', 'Pago recibido. Aún no pudimos confirmar con MP.');
        }

        try {
            $payClient = new PaymentClient();
            $payment   = $payClient->get((string) $paymentId);
        } catch (\Throwable $e) {
            Log::error('MP success handler error (get)', ['e' => $e->getMessage(), 'venta_id' => $ventaId, 'payment_id' => $paymentId]);
            return $this->redirResumen($ventaId)->with('info', 'Pago recibido. No se pudo confirmar con MP.');
        }

        // Si la metadata trae otra venta, respétala
        $ventaMetaId = $payment->metadata->venta_id ?? $payment->external_reference ?? null;
        if ($ventaMetaId && (int)$ventaMetaId !== (int)$ventaId) {
            $ventaId = (int)$ventaMetaId;
            $venta   = Ventas::find($ventaId) ?? $venta;
        }

        // Actualiza venta (idempotente)
        $alreadySame = ($venta->mp_payment_id === (string)$paymentId) && ($venta->estado === $payment->status);
        if (!$alreadySame) {
            $venta->update([
                'mp_payment_id'    => (string)$paymentId,
                'estado'           => $payment->status,        // approved|pending|rejected|in_process...
                'mp_status_detail' => $payment->status_detail ?? null,
                'mp_paid_at'       => $payment->status === 'approved' ? now() : null,
            ]);
        }

        // Si está approved, registrar pago + sumar a Caja (idempotente)
        if ($payment->status === 'approved') {
            $monto = (float) ($payment->transaction_amount ?? $venta->total ?? 0);

            if ($monto > 0) {
                $pago = PagosTienda::firstOrCreate(
                    ['mp_payment_id' => (string) $paymentId], // clave única anti-duplicado
                    [
                        'id_venta'    => $venta->id,
                        'descripcion' => 'Pago Mercado Pago (' . ($payment->payment_method_id ?? 'mp') . ')',
                        'total'       => $monto,
                    ]
                );

                if ($pago->wasRecentlyCreated) {
                    $this->sumarEnCaja($monto);
                } else {
                    Log::info('Pago MP ya registrado; no se duplica Caja (success)', [
                        'mp_payment_id' => (string)$paymentId
                    ]);
                }
            }
        }

        return $this->redirResumen($ventaId)->with('ok', 'Pago procesado (success sin webhook).');
    }

    public function failure($ventaId)
    {
        return $this->redirResumen($ventaId)->with('error', 'Pago no completado.');
    }

    public function pending($ventaId)
    {
        return $this->redirResumen($ventaId)->with('info', 'Pago pendiente.');
    }

    /**
     * Redirigir al resumen correcto según el flujo (vendedor/cliente/proveedor)
     */
    private function redirResumen($ventaId)
    {
        $venta = Ventas::find($ventaId);
        if ($venta && $venta->id_proveedor) return redirect()->route('proveedor.compra.ok', $ventaId);
        if (auth('web')->check())           return redirect()->route('vendedor.compra.ok',  $ventaId);
        return redirect()->route('cliente.compra.ok',  $ventaId);
    }

    /**
     * Sumar en caja del día (respetando zona horaria de Ajustes si existe)
     */
    private function sumarEnCaja(float $monto): void
    {
        if ($monto <= 0) return;

        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes['zona_horaria'])) {
            date_default_timezone_set($ajustes['zona_horaria']);
        }

        $hoy  = date('d/m/Y');
        $caja = Cajas::firstOrCreate(
            ['fecha' => $hoy],
            ['saldo_inicial' => 0, 'ingresos' => 0, 'egresos' => 0, 'estado' => 'Abierta']
        );

        $caja->update(['ingresos' => ($caja->ingresos ?? 0) + $monto]);
    }
}
