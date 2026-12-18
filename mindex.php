
<?php
include 'h.php';
include 'navbar.php';
?>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>

<style>
:root {
    --spark-blue: #1DA1F2;
    --spark-blue-hover: #1A8CD8;
    --spark-white: #FFFFFF;
    --spark-grey: #F7F9F9;
    --spark-border: #EFF3F4;
    --spark-text: #0F1419;
    --spark-muted: #536471;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}


.spark-section {
    padding: 70px 20px;
}

.spark-heading {
    text-align: center;
    margin-bottom: 40px;
}

.spark-heading h2 {
    color: var(--spark-text);
    font-size: 32px;
    font-weight: 750;
}

.spark-heading p {
    color: var(--spark-muted);
    margin-top: 10px;
}

/* HERO */
.hero {
    min-height: 540px;
    padding: 110px 20px 70px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    background: var(--spark-white);
}

.hero-content {
    max-width: 850px;
    position: relative;
    z-index: 1;
}

.hero-logo {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.2;
    z-index: 0;
    pointer-events: none;
}

.hero h1 {
    font-size: clamp(38px, 6vw, 64px);
    font-weight: 800;
    color: var(--spark-blue);
    margin-bottom: 18px;
}

.hero p {
    max-width: 720px;
    margin: auto;
    font-size: 18px;
    line-height: 1.8;
    color: var(--spark-muted);
}

.hero-buttons {
    margin-top: 30px;
}

.spark-btn {
    display: inline-block;
    padding: 12px 28px;
    margin: 7px;
    border-radius: 15px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.2s;
}

.spark-btn-primary {
    background: var(--spark-blue);
    color: white;
    border: 1px solid var(--spark-blue);
}

.spark-btn-primary:hover {
    background: var(--spark-blue-hover);
    color: white;
}

.spark-btn-outline {
    color: var(--spark-blue);
    border: 1px solid var(--spark-blue);
    background: white;
}

.spark-btn-outline:hover {
    background: #E8F5FD;
    color: var(--spark-blue);
}

/* ABOUT */
.about-section {
    background: var(--spark-grey);
}

.about-content {
    max-width: 900px;
    margin: auto;
    text-align: center;
    font-size: 17px;
    line-height: 1.9;
    color: var(--spark-muted);
}

/* FEATURES */
/* FEATURE CARDS */

.feature-card {
    height: 100%;
    padding: 30px 22px;
    text-align: center;
    background: #E8F5FD;
    border: 1px solid #D6ECFA;
    border-radius: 18px;
    transition: 0.25s;
}

.feature-card:hover {
    background: #D9EEFC;
    border-color: #1D9BF0;
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(29,155,240,0.12);
}

.feature-icon {
    width: 48px;
    height: 48px;
    color: #1D9BF0;
    stroke-width: 1.7;
    margin-bottom: 18px;
}

.feature-card h4 {
    color: #12649B;
    font-weight: 750;
}

.feature-card p {
    color: #365B73;
    line-height: 1.7;
}

/* WEATHER */
/* WEATHER DASHBOARD */

.weather-section {
    background: #FFFFFF;
}

.weather-card {
    max-width: 760px;
    margin: auto;
    padding: 35px 25px;
    border: 1px solid #CDE8FA;
    border-radius: 20px;
    background: #E8F5FD;
    text-align: center;
    box-shadow: 0 8px 25px rgba(29,155,240,0.08);
}

.weather-temp {
    font-size: 65px;
    font-weight: 800;
    color: #1687CE;
}

.weather-condition {
    color: #12649B;
    font-size: 23px;
    font-weight: 600;
}

.weather-location {
    color: #12649B;
    font-weight: 750;
    font-size: 19px;
}

.weather-main-icon {
    width: 70px;
    height: 70px;
    color: #1687CE;
    stroke-width: 1.6;
    margin: 12px auto;
}

.weather-details {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 25px;
}

.weather-details div {
    min-width: 120px;
    padding: 12px;
    background: rgba(255,255,255,0.65);
    border: 1px solid #D6ECFA;
    border-radius: 12px;
}

.weather-details h4 {
    font-size: 15px;
    color: #365B73;
}

.weather-details h3 {
    font-size: 21px;
    color: #12649B;
}

.weather-detail-icon {
    width: 19px;
    height: 19px;
    color: #1687CE;
    vertical-align: middle;
}

/* ACCESS */
.access-section {
    text-align: center;
    background: white;
}

.access-section p {
    color: var(--spark-muted);
}

/* RESPONSIVE */
@media(max-width: 600px) {
    .hero {
        min-height: 450px;
        padding-top: 100px;
    }

    .hero p {
        font-size: 16px;
    }

    .spark-heading h2 {
        font-size: 27px;
    }

    .weather-card {
        padding: 25px 15px;
    }

    .weather-temp {
        font-size: 52px;
    }
}
</style>


<!-- 1. HERO SECTION -->
<section class="hero" id="home">

    <div class="hero-content">

        <img
            src="t.png"
            alt="SPARK Logo"
            class="hero-logo"
            onerror="this.style.display='none'"
        >

        <h1>Welcome to SPARK</h1>

        <p>
            Your Academic Journey, Simplified.
            <br>
            A unified academic platform designed to make
            student information, academic records and
            performance tracking easier to access.
        </p>

        <div class="hero-buttons">
            <a href="mlogin.php" class="spark-btn spark-btn-primary">
                Login
            </a>

            <a href="mregistration.php" class="spark-btn spark-btn-outline">
                Get Started
            </a>
        </div>

    </div>
</section>


<!-- 2. ABOUT SPARK -->
<section class="spark-section about-section" id="about">

    <div class="spark-heading">
        <h2>About SPARK</h2>
        <p>Making academic information easier to access</p>
    </div>

    <div class="about-content">
        <p>
            SPARK is a student-focused academic portal
            designed to simplify access to academic
            information and student records.
        </p>

        <p>
            The platform provides a common space for
            students, faculty and administrators to
            access relevant academic information,
            manage records and monitor academic
            performance.
        </p>
    </div>
</section>


<!-- 3. FEATURES -->
<section class="spark-section features-section" id="features">

    <div class="spark-heading">
        <h2>What SPARK Offers</h2>
        <p>Academic tools in one convenient platform</p>
    </div>

    <div class="container">
        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
               <div class="feature-card">
    <i data-lucide="graduation-cap" class="feature-icon"></i>
    <h4>Student Portal</h4>
    <p>
        Access personal academic information
        and view your academic records.
    </p>
</div>
            </div>

            <div class="col-md-6 col-lg-3">
               <div class="feature-card">
    <i data-lucide="presentation" class="feature-icon"></i>
    <h4>Faculty Portal</h4>
    <p>
        Manage student academic information
        and related records.
    </p>
</div>
            </div>

            <div class="col-md-6 col-lg-3">
               <div class="feature-card">
    <i data-lucide="shield-check" class="feature-icon"></i>
    <h4>Administration</h4>
    <p>
        Manage portal access and
        administrative information.
    </p>
</div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
    <i data-lucide="chart-no-axes-column-increasing" class="feature-icon"></i>
    <h4>Academic Performance</h4>
    <p>
        View examination marks and
        monitor academic progress.
    </p>
</div>
            </div>

        </div>
    </div>
</section>


<!-- 4. WEATHER DASHBOARD -->
<section class="spark-section weather-section" id="weather-section">

    <div class="spark-heading">
        <h2>Local Weather</h2>
        <p>Weather conditions based on your current location</p>
    </div>

    <div class="weather-card">

        <div id="location" class="weather-location">
            Detecting your location...
        </div>

        <div id="weather">
            Please allow location access to view local weather.
        </div>

        <button
            type="button"
            onclick="detectLocation()"
            class="spark-btn spark-btn-primary">
            <i data-lucide="map-pin" class="weather-detect-icon"></i>
            Detect My Location
        </button>

    </div>
</section>


<!-- 5. LOGIN AND REGISTRATION -->
<section class="spark-section access-section" id="access">

    <div class="spark-heading">
        <h2>Get Started with SPARK</h2>
        <p>Access your academic portal using your account.</p>
    </div>

    <div>
        <a href="mlogin.php" class="spark-btn spark-btn-primary">
            Login
        </a>

        <a href="mregistration.php" class="spark-btn spark-btn-outline">
            Register
        </a>
    </div>

</section>


<!-- WEATHER JAVASCRIPT -->
<script>

// Weather code to Lucide icon mapping
function getWeatherIcon(code) {

    if (code === 0) return "sun";

    if (code === 1 || code === 2) return "cloud-sun";

    if (code === 3) return "cloud";

    if ([45, 48].includes(code)) return "cloud-fog";

    if ([51, 53, 55, 56, 57].includes(code)) return "cloud-drizzle";

    if ([61, 63, 65, 66, 67, 80, 81, 82].includes(code)) return "cloud-rain";

    if ([71, 73, 75, 77, 85, 86].includes(code)) return "cloud-snow";

    if ([95, 96, 99].includes(code)) return "cloud-lightning";

    return "cloud";
}


// Weather condition descriptions
function getWeatherCondition(code) {

    const conditions = {
        0: "Clear Sky",
        1: "Mainly Clear",
        2: "Partly Cloudy",
        3: "Overcast",
        45: "Fog",
        48: "Depositing Rime Fog",
        51: "Light Drizzle",
        53: "Moderate Drizzle",
        55: "Dense Drizzle",
        56: "Freezing Drizzle",
        57: "Dense Freezing Drizzle",
        61: "Slight Rain",
        63: "Moderate Rain",
        65: "Heavy Rain",
        66: "Freezing Rain",
        67: "Heavy Freezing Rain",
        71: "Slight Snow",
        73: "Moderate Snow",
        75: "Heavy Snow",
        77: "Snow Grains",
        80: "Rain Showers",
        81: "Moderate Rain Showers",
        82: "Violent Rain Showers",
        85: "Snow Showers",
        86: "Heavy Snow Showers",
        95: "Thunderstorm",
        96: "Thunderstorm with Hail",
        99: "Severe Thunderstorm with Hail"
    };

    return conditions[code] || "Weather condition unavailable";
}


let userLatitude = null;
let userLongitude = null;


async function getWeather(latitude, longitude) {

    const weatherBox = document.getElementById("weather");

    weatherBox.innerHTML = "Loading weather information...";

    const url =
        `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m&timezone=auto`;

    try {

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error("Weather service unavailable");
        }

        const data = await response.json();

        const current = data.current;

        const condition = getWeatherCondition(current.weather_code);

        const icon = getWeatherIcon(current.weather_code);

        weatherBox.innerHTML = `

            <i data-lucide="${icon}" class="weather-main-icon"></i>

            <div class="weather-temp">
                ${current.temperature_2m}°C
            </div>

            <div class="weather-condition">
                ${condition}
            </div>

            <div class="weather-details">

                <div>
                    <h4>
                        <i data-lucide="thermometer" class="weather-detail-icon"></i>
                        Feels Like
                    </h4>
                    <h3>${current.apparent_temperature}°C</h3>
                </div>

                <div>
                    <h4>
                        <i data-lucide="droplets" class="weather-detail-icon"></i>
                        Humidity
                    </h4>
                    <h3>${current.relative_humidity_2m}%</h3>
                </div>

                <div>
                    <h4>
                        <i data-lucide="wind" class="weather-detail-icon"></i>
                        Wind Speed
                    </h4>
                    <h3>${current.wind_speed_10m} km/h</h3>
                </div>

            </div>

            <p style="color:#536471; margin-top:20px;">
                Updated: ${current.time.replace("T", " ")}
            </p>

        `;

        lucide.createIcons();

    } catch (error) {

        weatherBox.innerHTML =
            "Unable to load weather. Please try again later.";

        console.error(error);

    }
}


async function getLocationName(latitude, longitude) {

    const locationBox = document.getElementById("location");

    try {

        const url =
            `https://geocoding-api.open-meteo.com/v1/reverse?latitude=${latitude}&longitude=${longitude}&language=en&format=json`;

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error("Location lookup failed");
        }

        const data = await response.json();

        if (data.results && data.results.length > 0) {

            const place = data.results[0];

            const name = place.name || "Your Location";
            const region = place.admin1 || "";

            locationBox.innerHTML =
                `<i data-lucide="map-pin" class="weather-detect-icon"></i>` +
                name + (region ? ", " + region : "");

        } else {

            locationBox.innerHTML =
                `<i data-lucide="map-pin" class="weather-detect-icon"></i>` +
                "Your Current Location";

        }

        lucide.createIcons();

    } catch (error) {

        locationBox.textContent = "Your Current Location";

        console.error(error);

    }
}


function detectLocation() {

    const locationBox = document.getElementById("location");

    const weatherBox = document.getElementById("weather");

    if (!navigator.geolocation) {

        locationBox.textContent = "Location not supported";

        weatherBox.textContent =
            "Your browser does not support location detection.";

        return;

    }

    locationBox.textContent = "Detecting your location...";

    weatherBox.textContent = "Please allow location access...";

    navigator.geolocation.getCurrentPosition(

        function(position) {

            userLatitude = position.coords.latitude;

            userLongitude = position.coords.longitude;

            getWeather(userLatitude, userLongitude);

            getLocationName(userLatitude, userLongitude);

        },

        function(error) {

            locationBox.textContent = "Location unavailable";

            weatherBox.textContent =
                "Location permission denied or unavailable. " +
                "Please enable location access and try again.";

        },

        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 300000
        }

    );

}


// Render the initial static Lucide icon
lucide.createIcons();

// Initial weather loading
detectLocation();

// Refresh weather every 10 minutes
setInterval(function() {

    if (userLatitude !== null && userLongitude !== null) {

        getWeather(userLatitude, userLongitude);

    }

}, 10 * 60 * 1000);

</script>


<?php
include 'footer.php';
?>
