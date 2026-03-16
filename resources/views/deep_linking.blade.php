
<html>
<head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>

<script>

console.log("the vault linking");
console.log("navigator.userAgent", navigator.userAgent);

const isAndroid = /android/i.test(navigator.userAgent);
const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);

let appOpened = false;

// detect if app opened
document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
        appOpened = true;
    }
});

if (isAndroid) {

    // open android app
    window.location.href = "intent://open#Intent;scheme=vaultguard;package=app.thevault;end";

    // fallback
    setTimeout(function () {
        if (!appOpened) {
            window.location.href = "https://play.google.com/store/apps/details?id=app.thevault";
        }
    }, 2000);
}

else if (isIOS) {

    // try open app
    window.location.href = "vaultguard://app.thevault";

    // fallback only if app not opened
    setTimeout(function () {
        if (!appOpened) {
            // window.location.href = "https://apps.apple.com/us/app/the-vault-app/id6470513838";
            window.location.href = "https://apps.apple.com/us/app/vault-guard/id6470513838";
        }
    }, 2000);
}

</script>

</body>
</html>

<!-- <html>
<head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>

<script>
    console.log("the vault linking");
    console.log("navigator.userAgent", navigator.userAgent);

    const isAndroid = navigator.userAgent.toLowerCase().includes("android");
    const isIOS = /iphone|ipad|ipod/.test(navigator.userAgent.toLowerCase());

    if (isAndroid) {
        // Try to open Android app using intent URL (best practice for modern Android)
      
           window.location = "intent://open#Intent;scheme=vaultguard;package=app.thevault;end";       

        // Fallback to Play Store if not installed
        setTimeout(function () {            
            window.location = 'https://play.google.com/store/apps/details?id=app.thevault';
        }, 2000);
    }

    if (isIOS) {
        // Try to open iOS app using custom URL scheme
        window.location = "vaultguard://app.thevault";

        // Fallback to App Store
        setTimeout(function () {
            window.location = "https://apps.apple.com/us/app/the-vault-app/id6470513838";
        }, 2000);
    }
</script>

</body>
</html>
 -->

