<?php
# APItoken
$api_token="c4ca4238a0b923820dcc509a6f75849b";
$api_token_secret="c81e728d9d4c2f636f067f89cc14862c";

# method
$method="POST";

# URL
$url="https://pi-pe.smp.ne.jp/api/service";

# query
$query_params=array();

# body
$body_params=array("db_title"	=> "hakai");

# request headers
$headers=array("Content-Type: application/json; charset=UTF-8: ".$api_token,
               "X-SPIRAL-API: database/select/request",
              );



# signature
$passkey=time();
$signature=hash_hmac("sha1", $api_token."&".$passkey, $api_token_secret);
$body_params["spiral_api_token"]=$api_token;
$body_params["passkey"]=$passkey;
$body_params["signature"]=$signature;

# set queparams
$url.="?".http_build_query($query_params);

# curl
$ch=curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

# set method
if($method==="POST" || $method==="PATCH" || $method==="PUT" || $method==="DELETE")
{
  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body_params, JSON_UNESCAPED_UNICODE));
}

# request
$response=curl_exec($ch);
curl_close($ch);

?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="robots" content="noindex, nofollow">
<title>SPIRAL CTF 2026</title>
</head>
<body>
<div align="center">
<h1>It is the FLAG of SPIRAL CTF 2026.</h1>
<?php /* spctf2026{akashic_rec0rds_Is_tHE_top_5ecRet_at_thi5_Pr0jeCT} */ ?>
<p>こんにちは、今日。</p>
<p>残酷なゴールへと突き進む今日よ、こんにちは。</p>
<p>でも、絶望だけじゃないと、今の私は知っている。</p>
</div>
</body>
</html>
