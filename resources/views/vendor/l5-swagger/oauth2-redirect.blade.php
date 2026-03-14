<!DOCTYPE html>
<html>
<head>
    <title>Swagger UI: OAuth2 Redirect</title>
</head>
<body onload="run()">
    <script>
        'use strict';
        function run () {
            var oauth2 = window.opener.swaggerUIRedirectOauth2;
            var sentState = oauth2.state;
            var redirectUrl = window.location.href;
            var issuedState = getQueryStringParam(redirectUrl, 'state');
            // console.log('Received state:', issuedState);
            // console.log('Sent state:', sentState);
            if (sentState !== issuedState) {
                // log.error('State value used was incorrect');
                window.close();
                return;
            }
            oauth2.auth.code = getQueryStringParam(redirectUrl, 'code');
            oauth2.auth.state = issuedState;
            for (var key in oauth2.state) {
                if (oauth2.state.hasOwnProperty(key)) {
                    oauth2.auth[key] = oauth2.state[key];
                }
            }
            window.setTimeout(function() {
                window.close();
            }, 1000);
        }

        function getQueryStringParam(url, param) {
            // console.log('getQueryStringParam', url, param);
            const urlObj = new URL(url);
            return urlObj.searchParams.get(param);
        }
    </script>
</body>
</html>
