function chargerPostAvecFetch() {
    fetch('https://jsonplaceholder.typicode.com/posts')
        .then(response => {
            if (!response.ok) {
                throw new Error("Erreur de réseau");
            }
            return response.json();
        })
        .then(data => console.log(data))
        .catch(error => console.error("Erreur :", error));
}

async function chargerPostAvecAsync() {
    const response = await fetch('https://jsonplaceholder.typicode.com/posts');
    if (!response.ok) {
        throw new Error("Erreur de réseau");
    }
    const data = await response.json();
    console.log(data);
    AffichePosts(data);
}

function AffichePosts(data) {
    let html = "";
    data.forEach((post) => {
        html += `<div><h1>${post.title}</h1></div>`;
        html += `<br />`;
        html += `<div>${post.id}</div>`;
        html += `<div>${post.body}</div>`;
    })
    document.getElementById("posts").innerHTML = html;
}

async function Chargeradresse() {
    let input = document.getElementById("input").value;
    if (input.length < 3) {
        return;
    }
    const response = await fetch('https://api-adresse.data.gouv.fr/search/?q=' + encodeURIComponent(input) + "&limit=5")
    if (!response.ok) {
        throw new Error("Erreur de réseau");
    }
    const data = await response.json();
    console.log(data);
    AfficheAdresse(data.features);
}

function AfficheAdresse(data) {
    let html = "";
    data.forEach((post) => {
        console.log(post);
        html += `<div>${post.properties.label}</div>`;
        html += `<br />`;
    })
    document.getElementById("posts").innerHTML = html;
    LisenerAdresse();
}

function LisenerAdresse() {
    document.getElementById("posts").addEventListener("click", function (event) {
        if (event.target.tagName === "DIV") {
            document.getElementById("input").value = event.target.textContent;
        }
    });
}

