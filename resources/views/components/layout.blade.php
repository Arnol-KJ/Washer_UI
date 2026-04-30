<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/flowbite@1.8.1/dist/flowbite.min.js"></script>
</head>

<body>
        <nav class="sticky-nav sticky bg-neutral-secondary-soft w-full z-20 top-0 start-0 border-b border-default ">
            <div class="max-w-screen-7xl flex flex-wrap items-center justify-between mx-auto p-4 ">
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">
                    <a href="/store/@yield('id')">
                        @yield('headNav')
                    </a>
                </span>
            </div>
        </nav>
    <div class="container mx-auto px-4 text-center w-full mt-2">
        <script>
            const storeId = @yield('id');
            const ws = new WebSocket(`ws://192.168.31.196:3000/laravel/store/${storeId}`);

            ws.addEventListener('open', async event => {
                console.log("Connected To server");

                ws.send(JSON.stringify({
                    type: "laravel",
                    name: "Php Server"
                }));
                try {
                    const response = await fetch("http://192.168.31.33:8080/api/storeBack", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            store_id: storeId,
                            status: "online"
                        })
                    });
                    const result = await response.json();
                    console.log(`Data Recieve is : ${result}`);
                } catch (error) {
                    console.error("Error sending to API:", error);
                }
            });

            ws.addEventListener('message', event => {
                console.log(`message : ${event.data}`);
            });

            ws.addEventListener('close', async event => {
                console.log(`Disconnected`);

                try {
                    const response = await fetch("http://192.168.31.33:8080/api/storeDown", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            store_id: storeId,
                            status: "offline"
                        })
                    });
                    const result = await response.json();
                    console.log(`Data Recieve is : ${result}`);
                } catch (error) {
                    console.error("Error sending to API:", error);
                }
            });

            window.sendData = function(action, espId) {
                if (ws.readyState === WebSocket.OPEN) {

                    const body = {
                        type: "laravel",
                        espId: espId,
                        current_action: action,
                    };

                    ws.send(JSON.stringify(body));

                } else {
                    console.log("WebSocket not ready. Current state:", ws.readyState);
                }
            }
        </script>
        @yield('content')
        @stack('script')
    </div>

</body>

</html>
