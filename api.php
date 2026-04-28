 <?php 
$location = $_GET["location"] ?? "kigali";

$url = "https://api.weatherapi.com/v1/current.json?key=26d14a2e275744a1a08193244261303&q=" . urlencode($location) . "&aqi=no";

$response = @file_get_contents($url);
$data = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-6 text-white">

        <!-- Title -->
        <h1 class="text-2xl font-bold text-center mb-6">Weather Checker</h1>

        <!-- Search Form -->
        <form method="get" class="flex gap-2 mb-6">
            <input 
                type="text" 
                name="location" 
                placeholder="Enter district or city"
                class="flex-1 px-4 py-2 rounded-xl text-gray-800 focus:outline-none focus:ring-2 focus:ring-white"
                value="<?php echo htmlspecialchars($location); ?>"
            >
            <button 
                type="submit"
                class="bg-white text-indigo-700 font-semibold px-4 py-2 rounded-xl hover:bg-gray-200 transition"
            >
                Search
            </button>
        </form>

        <!-- Weather Result -->
        <div class="bg-white/20 rounded-xl p-4 space-y-3">

            <?php if ($data && isset($data["location"])): ?>

                <div class="text-center">
                    <img 
                        src="https:<?php echo $data["current"]["condition"]["icon"]; ?>" 
                        alt="Weather icon"
                        class="mx-auto w-20 h-20"
                    >
                    <p class="text-xl font-semibold">
                        <?php echo htmlspecialchars($data["location"]["name"]); ?>
                    </p>
                    <p class="text-sm opacity-80">
                        <?php echo htmlspecialchars($data["location"]["region"]); ?>, 
                        <?php echo htmlspecialchars($data["location"]["country"]); ?>
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-center mt-4">
                    <div class="bg-white/10 p-3 rounded-lg">
                        <p class="text-sm opacity-80">Temperature</p>
                        <p class="text-lg font-bold">
                            <?php echo $data["current"]["temp_c"]; ?> °C
                        </p>
                    </div>

                    <div class="bg-white/10 p-3 rounded-lg">
                        <p class="text-sm opacity-80">Condition</p>
                        <p class="text-sm font-semibold">
                            <?php echo htmlspecialchars($data["current"]["condition"]["text"]); ?>
                        </p>
                    </div>
                </div>

                <p class="text-xs text-center mt-3 opacity-70">
                    Last updated: <?php echo $data["current"]["last_updated"]; ?>
                </p>

            <?php else: ?>

                <p class="text-center text-red-200 font-medium">
                    Unable to fetch weather data. Try another location.
                </p>

            <?php endif; ?>

        </div>
    </div>

</body>
</html>