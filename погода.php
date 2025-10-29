<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Погода в городе</title>
    <!-- Подключение Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Подключение иконок Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <!-- Подключение шрифта Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Основные стили */
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1, h2, h3 {
            color: #333;
        }
        /* Стили формы и кнопки */
        .input-group-append button {
            background-color: #2e74b2;
            border: none;
            color: white;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .input-group-append button:hover {
            background-color: #1c4c7f;
        }
        /* Дополнительные стили для погодных данных */
        .weather-details img {
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }
        .forecast-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            margin-top: 20px;
        }
        .clothing-recommendation {
            margin-top: 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="mt-5 mb-4 text-center">Узнайте погоду в вашем городе</h1>
    <form id="weatherForm" class="mb-4">
        <div class="input-group">
            <input type="text" class="form-control" name="city" id="cityInput" placeholder="Введите название города" required>
            <div class="input-group-append">
                <button type="button" class="btn" onclick="getWeather()"><i class="fas fa-search"></i></button>
            </div>
        </div>
    </form>

    <div id="weatherDisplay" class="text-center"></div>
</div>

<script>
    document.getElementById('weatherForm').addEventListener('submit', function(event) {
        event.preventDefault();
        getWeather();
    });

    async function getWeather() {
        const city = document.getElementById('cityInput').value;
        const apiKey = '79d1ca96933b0328e1c7e3e7a26cb347';
        const currentWeatherUrl = `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&lang=ru&appid=${apiKey}`;
        const forecastWeatherUrl = `https://api.openweathermap.org/data/2.5/forecast?q=${city}&units=metric&lang=ru&appid=${apiKey}`;

        try {
            // Текущая погода
            const currentWeatherResponse = await fetch(currentWeatherUrl);
            const currentWeatherData = await currentWeatherResponse.json();

            if (currentWeatherData.cod === 200) {
                const temperature = Math.round(currentWeatherData.main.temp);
                const displayElement = document.getElementById('weatherDisplay');
                displayElement.innerHTML = `
                    <div class="weather-details">
                        <img src="http://openweathermap.org/img/wn/${currentWeatherData.weather[0].icon}.png" alt="Погодная иконка">
                        <h2>Погода в городе ${city}:</h2>
                        <h3>Температура: ${temperature} °C</h3>
                        <h3>Описание: ${currentWeatherData.weather[0].description}</h3>
                    </div>
                `;

                // Добавление рекомендаций по одежде
                let recommendation = '';
                if (temperature < 0) {
                    recommendation = 'На улице мороз. Наденьте пуховик, теплые штаны, валенки и шапку с шарфом.';
                } else if (temperature < 10) {
                    recommendation = 'На улице холодно. Наденьте куртку, свитер, джинсы и теплую обувь.';
                } else if (temperature < 20) {
                    recommendation = 'На улице прохладно. Рекомендуется носить легкую куртку или свитер.';
                } else {
                    recommendation = 'На улице тепло. Вы можете носить легкую одежду.';
                }

                const recommendationElement = document.createElement('div');
                recommendationElement.classList.add('clothing-recommendation');
                recommendationElement.textContent = recommendation;
                displayElement.appendChild(recommendationElement);

                // Прогноз на 5 дней
                const forecastWeatherResponse = await fetch(forecastWeatherUrl);
                const forecastWeatherData = await forecastWeatherResponse.json();

                if (forecastWeatherData.cod === '200') {
                    const forecasts = forecastWeatherData.list.filter((data, index) => index % 8 === 0);
                    forecasts.forEach(forecast => {
                        const date = new Date(forecast.dt * 1000);
                        const day = date.toLocaleString('ru', { weekday: 'long', day: 'numeric', month: 'long' });
                        const temp = Math.round(forecast.main.temp);
                        const desc = forecast.weather[0].description;
                        const icon = forecast.weather[0].icon;
                        const iconUrl = `http://openweathermap.org/img/wn/${icon}.png`;

                        const forecastCard = document.createElement('div');
                        forecastCard.classList.add('forecast-card');
                        forecastCard.innerHTML = `
                            <h3>${day}</h3>
                            <img src="${iconUrl}" alt="${desc}">
                            <p>Температура: ${temp} °C</p>
                            <p>Описание: ${desc}</p>
                        `;
                        displayElement.appendChild(forecastCard);
                    });
                } else {
                    displayElement.innerHTML += '<p>Не удалось загрузить прогноз погоды на 5 дней. Попробуйте позже.</p>';
                }
            } else {
                const displayElement = document.getElementById('weatherDisplay');
                displayElement.innerHTML = '<p>Город не найден. Попробуйте еще раз.</p>';
            }
        } catch (error) {
            console.error('Ошибка:', error);
            const displayElement = document.getElementById('weatherDisplay');
            displayElement.innerHTML = '<p>Произошла ошибка при получении данных. Попробуйте позже.</p>';
        }
    }
</script>
</body>
</html>
