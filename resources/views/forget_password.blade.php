<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form name="form-verify-otp" method="POST" action="{{ route('verify-otp') }}">
        @csrf
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="text" name="otp" placeholder="Enter OTP" required maxlength="6">
        <button type="submit">Verify OTP</button>
    </form>

</body>

</html>