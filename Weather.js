function check(e) {
    if (e) e.preventDefault();

    const city = document.getElementById('search').value;

    if (!city) {
        alert("Please enter a city!");
        return;
    }

    fetch(`http://localhost/Weather/Weather.php?cityname=${city}`)
        .then(res => res.json())
        .then(data => {

            if (!data || !data.cityname) {
                alert("City not found");
                return;
            }

            const values = {
                City: data.cityname,
                Temperature: data.temp,
                Feel: data.feels,
                Humidity: data.humidity,
                Pressure: data.pressure,
                Speed: data.windspeed,
                Time: data.time,
                Date: data.date,
                Condition: data.condition
            };

            // save once
            initial = localStorage.setItem(values.City, JSON.stringify(values));

            if (initial !=  localStorage.setItem(values.City, JSON.stringify(values))){
                initial = localStorage.setItem(values.City, JSON.stringify(values))
            }

            // update UI (NO localStorage here)
            document.getElementById('cityn').innerHTML = values.City;
            document.getElementById('temp').innerHTML = `<br>${values.Temperature} °C`;
            document.getElementById('feel').innerHTML = `Feels like<br>${values.Feel} °C`;
            document.getElementById('humid').innerHTML = `Humidity<br>${values.Humidity} %`;
            document.getElementById('pres').innerHTML = `Pressure<br>${values.Pressure} hPa`;
            document.getElementById('windy').innerHTML = `Wind Speed<br>${values.Speed} m/s`;
            document.getElementById('time').innerHTML = `Time: ${values.Time}`;
            document.getElementById('date').innerHTML = `Date: ${values.Date}`;

            const weat = values.Condition;
            const img = document.getElementById('wimg');

            if (weat === "Clouds") {
                img.src = "http://openweathermap.org/img/wn/04d@2x.png";
            }
            else if (weat === "Snow") {
                img.src = "http://openweathermap.org/img/wn/13n@2x.png";
            }
            else if (weat === "Clear") {
                img.src = "http://openweathermap.org/img/wn/01d@2x.png";
            }
            else if (weat === "Rain"){
                img.src = "http://openweathermap.org/img/wn/10n@2x.png";
            }
            else if (weat === "Haze" || weat === "Smoke" ||weat === "Mist" || weat === "Fog" ||weat === "Dust"){
                img.src = "http://openweathermap.org/img/wn/50d@2x.png";
            }
            else if (weat === "Thunderstorm"){
                img.src = "http://openweathermap.org/img/wn/11n@2x.png";
            }
            else{
                img.src = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR2gON53SU6YuM98Z1867Yn63flCGGDnC7mIw&s";
            }
        })
}

document.getElementById('cn').addEventListener('click', check);

window.addEventListener('load', () => {
    check();
});
