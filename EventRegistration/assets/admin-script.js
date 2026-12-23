// Live search: show matching students without reloading the page.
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
                    results.textContent = students.length ? "Live matches:" : "No matches.";
                    for (let student of students) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/event-edit.php?id=" + encodeURIComponent(student.id);
                        link.textContent = student.name + " (" + student.id_number + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}
