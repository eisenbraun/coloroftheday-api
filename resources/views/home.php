<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color of the Day API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <style>
        #today {
            min-height: 14rem;
        }
    </style>
</head>

<body>
    <main class="container py-4">
        <h1 class="display-4">Color of the Day</h1>
        <p>Get a new color every day, or find the day a color belongs to.</p>

        <section id="today" class="rounded border p-4 mb-5 d-flex flex-column justify-content-end" aria-live="polite">
            <p id="today-date" class="mb-0">Loading today's color&hellip;</p>
            <p id="today-hex" class="display-5 mb-0"></p>
            <p id="today-name" class="mb-0"></p>
        </section>

        <h2>Version 2</h2>
        <p><code>GET https://colors.zoodinkers.com/api/v2</code></p>

        <h3 class="h4">Parameters</h3>
        <p>Both parameters are optional, but only one can be used at a time.</p>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Parameter</th>
                    <th scope="col">Format</th>
                    <th scope="col">Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>date</td>
                    <td>YYYY-MM-DD or YYYY-MM</td>
                    <td>The date of the color to retrieve, or a month to retrieve all of its colors. Defaults to today (UTC).</td>
                </tr>
                <tr>
                    <td>hex</td>
                    <td>RRGGBB</td>
                    <td>The color to find the date for. A leading <code>#</code> must be written as <code>%23</code>.</td>
                </tr>
            </tbody>
        </table>

        <h3 class="h4">Examples</h3>
        <ul>
            <li><a href="/api/v2?date=2027-05-10">https://colors.zoodinkers.com/api/v2?date=2027-05-10</a></li>
            <li><a href="/api/v2?date=2027-05">https://colors.zoodinkers.com/api/v2?date=2027-05</a></li>
            <li><a href="/api/v2?hex=11dddd">https://colors.zoodinkers.com/api/v2?hex=11dddd</a></li>
        </ul>

        <h3 class="h4">Response</h3>
        <pre class="bg-light border rounded p-3"><code>{
    "status": "success",
    "data": {
        "date": "2027-05-10",
        "hex": "#11dddd",
        "name": "Fish Boy"
    }
}</code></pre>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Property</th>
                    <th scope="col">Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>date</td>
                    <td>The date the color belongs to.</td>
                </tr>
                <tr>
                    <td>hex</td>
                    <td>The CSS hex value of the color.</td>
                </tr>
                <tr>
                    <td>name</td>
                    <td>The name of the color, or of the closest named color. Similar colors can share a name. <strong>NOTE:</strong> Color names may not correspond to CSS color names and should not be used as such.</td>
                </tr>
            </tbody>
        </table>

        <h3 class="h4">Month response</h3>
        <p>When <code>date</code> is a month, <code>data</code> is an array with one color per day, in date order. This example is shortened.</p>
        <pre class="bg-light border rounded p-3"><code>{
    "status": "success",
    "data": [
        {
            "date": "2027-05-01",
            "hex": "#467b48",
            "name": "Kemp Kelly"
        },
        {
            "date": "2027-05-02",
            "hex": "#0bb39f",
            "name": "Pool Green"
        }
    ]
}</code></pre>

        <h3 class="h4">Errors</h3>
        <p>Errors have a <code>status</code> of <code>fail</code>, or <code>error</code> for a server problem, and <code>data</code> describes what went wrong.</p>
        <ul>
            <li><code>422</code>: The date or hex is invalid, or both were sent.</li>
            <li><code>404</code>: No date has that color. There are more colors than dates from year 0000 to 9999, so about 4 in 5 colors have no date.</li>
            <li><code>429</code>: Too many requests. The limit is 60 per minute.</li>
        </ul>

        <h2 class="mt-5">Version 1</h2>
        <p><code>GET https://colors.zoodinkers.com/api</code> or <code>GET https://colors.zoodinkers.com/api/v1</code></p>
        <p>Version 1 is still available. It accepts only <code>date</code> and returns <code>date</code>, <code>hex</code>, and <code>name</code> without <code>status</code> or <code>data</code>. Invalid dates return a <code>422</code> status. Its colors are different from version 2.</p>
        <p><a href="/api/v1?date=2027-04-01">https://colors.zoodinkers.com/api/v1?date=2027-04-01</a></p>
    </main>

    <script>
        // Black or white, whichever has more contrast with the color (WCAG relative luminance)
        function textColorFor(hex) {
            const [r, g, b] = [1, 3, 5].map((start) => {
                const channel = parseInt(hex.slice(start, start + 2), 16) / 255;
                return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
            });
            return 0.2126 * r + 0.7152 * g + 0.0722 * b > 0.179 ? '#000' : '#fff';
        }

        async function showTodaysColor() {
            const dateText = document.getElementById('today-date');

            try {
                const response = await fetch('/api/v2');
                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const { data } = await response.json();
                const today = document.getElementById('today');
                today.style.backgroundColor = data.hex;
                today.style.color = textColorFor(data.hex);
                dateText.textContent = data.date;
                document.getElementById('today-hex').textContent = data.hex;
                document.getElementById('today-name').textContent = data.name;
            } catch (error) {
                console.error(error);
                dateText.textContent = "Today's color could not be loaded. Please try again later.";
            }
        }

        showTodaysColor();
    </script>
</body>

</html>
