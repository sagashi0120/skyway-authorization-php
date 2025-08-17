<?php
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data),"+/","-_"),"=");
}
function uuidv4() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data),4));
}
$appId = "ここにアプリケーションIDをペーストしてください";
$secret = "ここにシークレットキーをペーストしてください";
$now = time();
$payload = [
    "jti" => uuidv4(),
    "iat" => $now,
    "exp" => $now + 60 * 60 * 24,
    "version" => 3,
    "scope" => [
        "appId" => $appId,
        "rooms" => [
            [
                "name" => "*",
                "methods" => [
                    "create",
                    "close",
                    "updateMetadata"
                ],
                "member" => [
                    "name" => "*",
                    "methods" => [
                        "publish",
                        "subscribe",
                        "updateMetadata"
                    ]
                ]
            ]
        ]
    ]
];
$header = [
    "alg" => "HS256",
    "typ" => "JWT"
];
$base64Header = base64UrlEncode(json_encode($header,JSON_UNESCAPED_SLASHES));
$base64Payload = base64UrlEncode(json_encode($payload,JSON_UNESCAPED_SLASHES));
$signature = base64UrlEncode(hash_hmac("sha256","$base64Header.$base64Payload",$secret,true));
$jwt = "$base64Header.$base64Payload.$signature";

echo $jwt;
