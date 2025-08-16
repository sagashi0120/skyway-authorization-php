<?php
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data),"+/","-_"),"=");
}
$appId = "ここにアプリケーションIDをペーストしてください";
$secret = "ここにシークレットキーをペーストしてください";
$now = time();
$payload = [
    "jti" => bin2hex(random_bytes(10)),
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
