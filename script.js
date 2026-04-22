window.onload = function() {
    console.log("Page Loaded. Fetching weather...");
    
    // Use the full local path to be safe
    fetch('api.php?action=weather')
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(data => {
        console.log("Weather data received:", data);
        document.getElementById('weather-data').innerHTML = 
            `<h4 class="text-success">${data.temp}°C</h4><p class="text-muted">${data.desc}</p>`;
    })
    .catch(error => {
        console.error("Weather Fetch Error:", error);
        document.getElementById('weather-data').innerHTML = "Service Unavailable";
    });
};

function getRecommendation() {
    let soil = document.getElementById('soilType').value;
    if(!soil) return alert("Select soil type");

    fetch(`api.php?action=recommend&soil=${soil}`)
    .then(response => response.json())
    .then(data => {
        document.getElementById('result').innerHTML = 
            `<div class="alert alert-success mt-3">Suggested: <strong>${data.crop}</strong></div>`;
    })
    .catch(err => console.error("Advisor Error:", err));
}