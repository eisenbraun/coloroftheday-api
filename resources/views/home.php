<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color of the Day API</title>
    <meta name="description" content="Color of the Day: a read-only API that returns a new color every day, or finds the day a color belongs to.">
    <link rel="icon" href="/favicon.ico">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5/dist/index.global.js" integrity="sha384-t+qLIxS5zM/KF99/doWY+dxTsavdvgayaZt8A9ntLsUjEkiXzYl5M3Ij8zVFPL9j" crossorigin="anonymous"></script>
</head>

<body class="flex min-h-full flex-col bg-stone-50 text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3" aria-label="Main">
            <a href="/" class="flex items-center gap-2 text-xl font-bold tracking-tight">
                Color of the Day
                <span class="rounded-full bg-red-600 px-2 py-0.5 text-xs font-semibold text-white">API v2</span>
            </a>
            <ul class="flex gap-1 text-sm font-medium">
                <li><a href="#v2" class="block rounded-md px-3 py-2 text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900">Version 2</a></li>
                <li><a href="#v1" class="block rounded-md px-3 py-2 text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900">Version 1</a></li>
            </ul>
        </nav>
    </header>

    <main class="flex-1">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <section class="mb-8">
                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Color of the Day</h1>
                <p class="mt-3 max-w-2xl text-lg text-stone-600">Get a new color every day, or find the day a color belongs to.</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="#v2" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700">Read the docs</a>
                    <a href="/api/v2" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-stone-100">View today's JSON</a>
                </div>
            </section>

            <div class="grid gap-8 lg:grid-cols-2">
                <section aria-labelledby="today-heading" class="flex min-w-0 flex-col rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 id="today-heading" class="mb-4 text-sm font-semibold tracking-wide text-stone-500 uppercase">Today's color</h2>
                    <div id="today" class="flex min-h-64 flex-1 flex-col justify-end rounded-lg border border-stone-200 p-6" aria-live="polite">
                        <p id="today-date">Loading today's color&hellip;</p>
                        <p id="today-hex" class="text-5xl font-bold tracking-tight"></p>
                        <p id="today-name" class="mt-1 text-lg"></p>
                    </div>
                </section>

                <section aria-labelledby="json-heading" class="flex min-w-0 flex-col rounded-xl border border-stone-800 bg-stone-900 text-stone-100 shadow-sm">
                    <h2 id="json-heading" class="border-b border-stone-700 px-4 py-3 text-sm font-semibold tracking-wide text-stone-400 uppercase">The JSON</h2>
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        <div>
                            <p class="mb-1 text-xs text-stone-400">Request (JavaScript)</p>
                            <pre class="overflow-x-auto rounded-md bg-stone-950 p-3 font-mono text-xs leading-relaxed text-emerald-300"><code>const response = await fetch('https://colors.zoodinkers.com/api/v2');
const { data } = await response.json();</code></pre>
                        </div>
                        <div class="flex flex-1 flex-col">
                            <p id="json-status" class="mb-1 text-xs text-stone-400">Response</p>
                            <pre class="flex-1 overflow-x-auto rounded-md bg-stone-950 p-3 font-mono text-xs leading-relaxed"><code id="json-body">Waiting for the API&hellip;</code></pre>
                        </div>
                    </div>
                </section>
            </div>

            <section id="v2" aria-labelledby="v2-heading" class="mt-12 scroll-mt-6">
                <h2 id="v2-heading" class="text-3xl font-bold tracking-tight">Version 2</h2>
                <p class="mt-2 text-stone-600"><code class="font-mono text-sm break-words">GET https://colors.zoodinkers.com/api/v2</code></p>

                <div class="mt-6 space-y-8">
                    <section class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-bold">Parameters</h3>
                        <p class="mt-2 text-stone-700">Both parameters are optional, but only one can be used at a time.</p>
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="border-b border-stone-300 text-stone-500">
                                    <tr>
                                        <th scope="col" class="py-2 pr-6 font-semibold">Parameter</th>
                                        <th scope="col" class="py-2 pr-6 font-semibold">Format</th>
                                        <th scope="col" class="py-2 font-semibold">Description</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200 align-top text-stone-700">
                                    <tr>
                                        <td class="py-3 pr-6 font-mono font-medium text-stone-900">date</td>
                                        <td class="py-3 pr-6">YYYY-MM-DD or YYYY-MM</td>
                                        <td class="min-w-60 py-3">The date of the color to retrieve, or a month to retrieve all of its colors. Defaults to today (UTC).</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 pr-6 font-mono font-medium text-stone-900">hex</td>
                                        <td class="py-3 pr-6">RRGGBB</td>
                                        <td class="min-w-60 py-3">The color to find the date for. A leading <code class="rounded bg-stone-100 px-1 font-mono">#</code> must be written as <code class="rounded bg-stone-100 px-1 font-mono">%23</code>.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3 class="mt-8 text-xl font-bold">Examples</h3>
                        <ul class="mt-2 space-y-2 font-mono text-sm break-words">
                            <li><a href="/api/v2?date=2027-05-10" class="underline hover:text-red-600">https://colors.zoodinkers.com/api/v2?date=2027-05-10</a></li>
                            <li><a href="/api/v2?date=2027-05" class="underline hover:text-red-600">https://colors.zoodinkers.com/api/v2?date=2027-05</a></li>
                            <li><a href="/api/v2?hex=11dddd" class="underline hover:text-red-600">https://colors.zoodinkers.com/api/v2?hex=11dddd</a></li>
                        </ul>
                    </section>

                    <div class="grid gap-8 lg:grid-cols-2">
                        <section class="min-w-0 rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                            <h3 class="text-xl font-bold">Response</h3>
                            <pre class="mt-4 overflow-x-auto rounded-md bg-stone-950 p-4 font-mono text-xs leading-relaxed text-stone-100"><code>{
    "status": "success",
    "data": {
        "date": "2027-05-10",
        "hex": "#11dddd",
        "name": "Fish Boy"
    }
}</code></pre>
                            <div class="mt-4 overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead class="border-b border-stone-300 text-stone-500">
                                        <tr>
                                            <th scope="col" class="py-2 pr-6 font-semibold">Property</th>
                                            <th scope="col" class="py-2 font-semibold">Description</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 align-top text-stone-700">
                                        <tr>
                                            <td class="py-3 pr-6 font-mono font-medium text-stone-900">date</td>
                                            <td class="py-3">The date the color belongs to.</td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 pr-6 font-mono font-medium text-stone-900">hex</td>
                                            <td class="py-3">The CSS hex value of the color.</td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 pr-6 font-mono font-medium text-stone-900">name</td>
                                            <td class="py-3">The name of the color, or of the closest named color. Similar colors can share a name. <strong>NOTE:</strong> Color names may not correspond to CSS color names and should not be used as such.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="min-w-0 rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                            <h3 class="text-xl font-bold">Month response</h3>
                            <p class="mt-2 text-stone-700">When <code class="rounded bg-stone-100 px-1 font-mono text-sm">date</code> is a month, <code class="rounded bg-stone-100 px-1 font-mono text-sm">data</code> is an array with one color per day, in date order. This example is shortened.</p>
                            <pre class="mt-4 overflow-x-auto rounded-md bg-stone-950 p-4 font-mono text-xs leading-relaxed text-stone-100"><code>{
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
                        </section>
                    </div>

                    <section class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-bold">Errors</h3>
                        <p class="mt-2 text-stone-700">Errors have a <code class="rounded bg-stone-100 px-1 font-mono text-sm">status</code> of <code class="rounded bg-stone-100 px-1 font-mono text-sm">fail</code>, or <code class="rounded bg-stone-100 px-1 font-mono text-sm">error</code> for a server problem, and <code class="rounded bg-stone-100 px-1 font-mono text-sm">data</code> describes what went wrong.</p>
                        <ul class="mt-4 space-y-2 text-stone-700">
                            <li><code class="font-mono text-sm font-semibold text-red-600">422</code>: The date or hex is invalid, or both were sent.</li>
                            <li><code class="font-mono text-sm font-semibold text-red-600">404</code>: No date has that color. There are more colors than dates from year 0000 to 9999, so about 4 in 5 colors have no date.</li>
                            <li><code class="font-mono text-sm font-semibold text-red-600">429</code>: Too many requests. The limit is 60 per minute.</li>
                        </ul>
                    </section>
                </div>
            </section>

            <section id="v1" aria-labelledby="v1-heading" class="mt-12 scroll-mt-6">
                <h2 id="v1-heading" class="text-3xl font-bold tracking-tight">Version 1</h2>
                <div class="mt-6 space-y-4 rounded-xl border border-stone-200 bg-white p-6 text-stone-700 shadow-sm">
                    <p class="break-words"><code class="font-mono text-sm">GET https://colors.zoodinkers.com/api</code> or <code class="font-mono text-sm">GET https://colors.zoodinkers.com/api/v1</code></p>
                    <p>Version 1 is still available. It accepts only <code class="rounded bg-stone-100 px-1 font-mono text-sm">date</code> and returns <code class="rounded bg-stone-100 px-1 font-mono text-sm">date</code>, <code class="rounded bg-stone-100 px-1 font-mono text-sm">hex</code>, and <code class="rounded bg-stone-100 px-1 font-mono text-sm">name</code> without <code class="rounded bg-stone-100 px-1 font-mono text-sm">status</code> or <code class="rounded bg-stone-100 px-1 font-mono text-sm">data</code>. Invalid dates return a <code class="rounded bg-stone-100 px-1 font-mono text-sm">422</code> status. Its colors are different from version 2.</p>
                    <p class="font-mono text-sm break-words"><a href="/api/v1?date=2027-04-01" class="underline hover:text-red-600">https://colors.zoodinkers.com/api/v1?date=2027-04-01</a></p>
                </div>
            </section>
        </div>
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-stone-500">
            API by <a href="https://michaeleisenbraun.com/" class="underline hover:text-stone-900" target="_blank" rel="noopener">Michael Eisenbraun</a>.
        </div>
    </footer>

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
            const jsonBody = document.getElementById('json-body');

            try {
                const response = await fetch('/api/v2');
                document.getElementById('json-status').textContent = `Response · ${response.status}`;
                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const json = await response.json();
                const { data } = json;
                const today = document.getElementById('today');
                today.style.backgroundColor = data.hex;
                today.style.color = textColorFor(data.hex);
                dateText.textContent = data.date;
                document.getElementById('today-hex').textContent = data.hex;
                document.getElementById('today-name').textContent = data.name;
                jsonBody.textContent = JSON.stringify(json, null, 4);
            } catch (error) {
                console.error(error);
                dateText.textContent = "Today's color could not be loaded. Please try again later.";
                jsonBody.textContent = 'The response could not be loaded.';
            }
        }

        showTodaysColor();
    </script>
</body>

</html>
