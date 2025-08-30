<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>BTC Option Surface</title>
</head>

<body>
    <h1>BTC Call Option Surface</h1>
    <div id="surfaceChart" style="width:100%;height:600px;"></div>

    <script src="{{asset('js-poly.js')}}"></script>
    <script>
        // داده‌ها از Backend
        const options = @json($options);

        // 1️⃣ گرفتن آرایه‌های یکتا
        let strikes = [...new Set(options.map(o => o.strike))].sort((a, b) => a - b);
        let expirations = [...new Set(options.map(o => o.expiration))].sort();

        // تبدیل تاریخ‌ها به timestamp برای محور Y
        let expirationNumbers = expirations.map(d => new Date(d).getTime());

        // 2️⃣ ساخت ماتریس Z = Exar
        let zMatrix = expirations.map(exp => {
            return strikes.map(strike => {
                let opt = options.find(o => o.strike === strike && o.expiration === exp && o.option_type === 'call');
                if (!opt || !opt.mark_price) return 0;

                // Exar تقریبی
                let exar = parseFloat(opt.mark_price) / parseFloat(opt.strike) * 100;
                return exar;
            });
        });

        // 3️⃣ داده Plotly
        let data = [{
            x: strikes,
            y: expirationNumbers,
            z: zMatrix,
            type: 'surface',
            colorscale: 'Viridis',
            showscale: true
        }];

        // 4️⃣ Layout با ticktext برای تاریخ‌ها
        let layout = {
            title: 'BTC Call Option Surface (Exar)',
            scene: {
                xaxis: {
                    title: 'Strike Prices'
                },
                yaxis: {
                    title: 'Expiration Date',
                    tickvals: expirationNumbers,
                    ticktext: expirations
                },
                zaxis: {
                    title: 'Exar'
                }
            }
        };

        // 5️⃣ رسم نمودار
        Plotly.newPlot('surfaceChart', data, layout);
    </script>
</body>

</html>