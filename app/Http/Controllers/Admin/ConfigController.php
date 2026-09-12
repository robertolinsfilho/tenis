<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StoreMailer;
use Illuminate\Http\Request;
use Throwable;

class ConfigController extends Controller
{
    public function __construct(private StoreMailer $mailer) {}

    public function index()
    {
        return view('admin.config', [
            'store' => config('store'),
            'pagbankReady' => filled(config('pagbank.token')),
            'pagbankSandbox' => (bool) config('pagbank.sandbox'),
            'infinitepayReady' => filled(ltrim((string) config('infinitepay.handle'), '$')),
            'infinitepayHandle' => ltrim((string) config('infinitepay.handle'), '$'),
            'infinitepayTest' => (bool) config('infinitepay.test'),
            'mailReady' => $this->mailer->ready(),
            'mailer' => (string) config('mail.default'),
            'mailFrom' => (string) config('mail.from.address'),
        ]);
    }

    public function testMail(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $this->mailer->test($data['email']);
        } catch (Throwable $e) {
            return back()->with('error', 'Não foi possível enviar: '.$e->getMessage());
        }

        return back()->with('success', 'E-mail de teste enviado para '.$data['email'].'.');
    }
}
