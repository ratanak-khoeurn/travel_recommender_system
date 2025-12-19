function getRecommendation() {
    const category = document.getElementById('category').value;
    const budget = document.getElementById('budget').value;

    fetch("/api/recommend", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')?.content
        },
        body: JSON.stringify({ category, budget })
    })
        .then(res => res.json())
        .then(data => {
            let html = "";
            data.forEach(item => {
                html += `
                <div class="card">
                    <h3>${item.name}</h3>
                    <p>${item.country}</p>
                    <p>⭐ ${item.rating}</p>
                </div>
            `;
            });
            document.getElementById("result").innerHTML = html;
        });
}
