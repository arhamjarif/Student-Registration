// AJAX GET request
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

// Live search
let searchBox = document.getElementById("LiveSearch");
if (searchBox) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;

    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;

        timer = setTimeout(function () {
            requestJSON("../Controller/search.php?search=" + encodeURIComponent(value),
                function (students) {
                    if (current !== requestNumber) return;
                    results.textContent = students.length
                     ? "Live matches: " + students.length + " found"
                          : "No matches.";
                    for (let student of students) {
                        let item = document.createElement("p");
                        item.textContent = student.name + " (" + student.student_id + ")";
                        results.appendChild(item);
                    }
                },
                function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}