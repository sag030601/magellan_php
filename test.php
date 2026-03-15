<?php
session_start();

/* ================= CONFIG ================= */
$AUTH_KEY = "YOUR_MSG91_AUTHKEY"; // 🔴 put your real MSG91 auth key

/* ================= AJAX HANDLER ================= */
if (isset($_POST['action'])) {
    header("Content-Type: application/json");

    /* ---------- SEND OTP ---------- */
    if ($_POST['action'] === "send") {

        $mobileRaw = trim($_POST['mobile']);
        $mobile = "91" . $mobileRaw;

        // store mobile for verification
        $_SESSION['mobile'] = $mobileRaw;

        $payload = json_encode([
            "mobile" => $mobile
        ]);

        $ch = curl_init("https://api.msg91.com/api/v5/otp");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "authkey: $AUTH_KEY"
            ]
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        // MSG91 India often returns request_id instead of token
        if (isset($data['type']) && $data['type'] === "success") {
            echo json_encode([
                "success" => true,
                "message" => "OTP SENT",
                "raw" => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "OTP FAILED",
                "raw" => $data
            ]);
        }
        exit;
    }

    /* ---------- VERIFY OTP (MOBILE + OTP) ---------- */
    if ($_POST['action'] === "verify") {

        $otp = trim($_POST['otp']);
        $mobile = "91" . ($_SESSION['mobile'] ?? "");

        $payload = json_encode([
            "mobile" => $mobile,
            "otp" => $otp
        ]);

        $ch = curl_init("https://api.msg91.com/api/v5/otp/verify");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "authkey: $AUTH_KEY"
            ]
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if (isset($data['type']) && $data['type'] === "success") {
            echo json_encode([
                "success" => true,
                "message" => "OTP VERIFIED",
                "raw" => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "INVALID OTP",
                "raw" => $data
            ]);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>MSG91 OTP – One File (India)</title>
</head>
<body>

<h3>Send OTP</h3>
<input id="mobile" placeholder="10 digit mobile">
<button onclick="sendOTP()">Send OTP</button>

<br><br>

<h3>Verify OTP</h3>
<input id="otp" placeholder="Enter OTP">
<button onclick="verifyOTP()">Verify OTP</button>

<pre id="log"></pre>

<script>
function sendOTP() {
    fetch("test.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=send&mobile=" + mobile.value
    })
    .then(r => r.json())
    .then(d => log.textContent = JSON.stringify(d, null, 2));
}

function verifyOTP() {
    fetch("test.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=verify&otp=" + otp.value
    })
    .then(r => r.json())
    .then(d => log.textContent = JSON.stringify(d, null, 2));
}
</script>

</body>
</html>
