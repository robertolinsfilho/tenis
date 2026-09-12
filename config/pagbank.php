<?php

$sandbox = filter_var(env('PAGBANK_SANDBOX', true), FILTER_VALIDATE_BOOL);
$token = trim((string) env('PAGBANK_TOKEN'), " \t\n\r\0\x0B\"'");
$publicKey = trim((string) env('PAGBANK_PUBLIC_KEY'), " \t\n\r\0\x0B\"'");

return [
    'token' => $token,
    'public_key' => $publicKey !== '' ? $publicKey : ($sandbox
        ? 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAr+ZqgD892U9/HXsa7XqBZUayPquAfh9xx4iwUbTSUAvTlmiXFQNTp0Bvt/5vK2FhMj39qSv1zi2OuBjvW38q1E374nzx6NNBL5JosV0+SDINTlCG0cmigHuBOyWzYmjgca+mtQu4WczCaApNaSuVqgb8u7Bd9GCOL4YJotvV5+81frlSwQXralhwRzGhj/A57CGPgGKiuPT+AOGmykIGEZsSD9RKkyoKIoc0OS8CPIzdBOtTQCIwrLn2FxI83Clcg55W8gkFSOS6rWNbG5qFZWMll6yl02HtunalHmUlRUL66YeGXdMDC2PuRcmZbGO5a/2tbVppW6mfSWG3NPRpgwIDAQAB'
        : null),
    'sandbox' => $sandbox,
    'timeout' => 25,
];
