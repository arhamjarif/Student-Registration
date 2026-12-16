document.addEventListener("DOMContentLoaded", function () {

    // Get HTML elements
    const header = document.querySelector("header");
    const clubsSection = document.getElementById("clubs");
    const registrationSection = document.getElementById("registration");

    const form = document.getElementById("clubForm");
    const clubSelect = document.getElementById("club");

    // Get the main registration button
    const mainButton = Array.from(
        registrationSection.querySelectorAll("button")
    ).find(button =>
        button.textContent.includes("GO TO REGISTRATION FORM")
    );

    if (!header || !clubsSection || !registrationSection || !form || !clubSelect || !mainButton) {
        console.error("Required HTML elements are missing.");
        return;
    }

    // Create new pages
    const selectionPage = document.createElement("section");
    const clubPage = document.createElement("section");

    selectionPage.id = "selectionPage";
    clubPage.id = "clubPage";

    document.body.append(selectionPage, clubPage);

    // Move the main button outside the registration form section
    const mainButtonContainer = document.createElement("div");
    mainButtonContainer.appendChild(mainButton);

    clubsSection.after(mainButtonContainer);

    // Hide registration section initially
    registrationSection.style.display = "none";
    selectionPage.style.display = "none";
    clubPage.style.display = "none";

    // Club information
    const clubDetails = {
        Programming: {
            title: "Programming Club",
            description: "Turn your ideas into real-world software.",
            questions: [
                {
                    label: "Which programming languages do you know?",
                    name: "programming_languages",
                    type: "text",
                    placeholder: "Example: C, C++, Python, Java"
                },
                {
                    label: "Do you have any programming projects?",
                    name: "programming_projects",
                    type: "select",
                    options: ["Yes", "No" ]
                },
                {
                    label: "What area interests you most?",
                    name: "programming_interest",
                    type: "select",
                    options: [
                        "Web Development",
                        "App Development",
                        "Artificial Intelligence",
                        "Competitive Programming",
                        "Software Engineering"
                    ]
                }
            ]
        },

        Robotics: {
            title: "Robotics Club",
            description: "Explore robotics, electronics and automation.",
            questions: [
                {
                    label: "Do you have experience with Arduino?",
                    name: "arduino",
                    type: "select",
                    options: ["Yes", "No", "Beginner"]
                },
                {
                    label: "Do you know electronics?",
                    name: "electronics",
                    type: "select",
                    options: ["Yes", "No", "A little"]
                },
                {
                label: "Upload a photo or video of an electronics device you have built (optional)",
                name: "robotics_project_file",
                type: "file",
                accept: "image/*,video/*",
                required: false
            },
            {
                label: "Which area interests you?",
                    name: "robotics_interest",
                    type: "select",
                    options: [
                        "Robot Building",
                        "Automation",
                        "Artificial Intelligence",
                        "Electronics",
                        "Research"
                    ]
                }
            ]
        },

        Cultural: {
            title: "Cultural Club",
            description: "Express your creativity and celebrate culture.",
            questions: [
                {
                    label: "Which activity interests you?",
                    name: "cultural_activity",
                    type: "select",
                    options: [
                        "Singing",
                        "Dancing",
                        "Acting",
                        "Photography",
                        "Event Management",
                        "Writing"
                    ]
                },
                {
                    label: "Have you participated in cultural events before?",
                    name: "cultural_experience",
                    type: "select",
                    options: ["Yes", "No"]
                },
                {
                    label: "What would you like to contribute?",
                    name: "cultural_contribution",
                    type: "textarea",
                    placeholder: "Share your ideas..."
            
                },{
                    label: "Upload a picture of your cultural activities or events (optional)",
                    name: "cultural_activity_file",
                    type: "file",
                    accept: "image/*",
                    required: false
}
            ]
        },

        Sports: {
            title: "Sports Club",
            description: "Build teamwork, confidence and sportsmanship.",
            questions: [
                {
                    label: "Which sport do you play?",
                    name: "sport",
                    type: "select",
                    options: [
                        "Football",
                        "Cricket",
                        "Badminton",
                        "Basketball",
                        "Volleyball",
                        "Other"
                    ]
                },
                {
                    label: "Do you have previous sports experience?",
                    name: "sports_experience",
                    type: "select",
                    options: [
                        "Beginner",
                        "Intermediate",
                        "Advanced"
                    ]
                },
                {
                    label: "How often do you practice?",
                    name: "practice",
                    type: "select",
                    options: [
                        "Daily",
                        "Weekly",
                        "Occasionally"
                    ]
                },{
                    label: "Upload a certificate or picture of your sports awards (optional)",
                    name: "sports_award_file",
                    type: "file",
                    accept: "image/*,.pdf",
                    required: false
                }
            ]
        }
    };

   
    // Main registration button
    mainButton.removeAttribute("onclick");

    mainButton.addEventListener("click", function () {
        showPage("selection");
    });

    // Create club selection page
    selectionPage.innerHTML = `
        <h2>Choose Your Club</h2>
        <p>Select the club you want to become part of.</p>
        <br>
    `;

    Object.keys(clubDetails).forEach(club => {

        const card = document.createElement("article");

        card.innerHTML = `
            <h3>${clubDetails[club].title}</h3>
            <p>${clubDetails[club].description}</p>
        `;

        const button = document.createElement("button");

        button.type = "button";
        button.textContent = "REGISTER FOR THIS CLUB →";
        button.style.marginTop = "18px";

        button.addEventListener("click", function () {
            openClubPage(club);
        });

        card.appendChild(button);
        selectionPage.appendChild(card);
    });

    // Back button
    function createBackButton(destination) {

        const button = document.createElement("button");

        button.type = "button";
        button.textContent = "← GO BACK";
        button.style.marginBottom = "25px";

        button.addEventListener("click", function () {
            showPage(destination);
        });

        return button;
    }

    // Display selected club page
    function openClubPage(club) {

        const details = clubDetails[club];

        if (!details) return;

        clubPage.innerHTML = "";

        clubPage.appendChild(createBackButton("selection"));

        const title = document.createElement("h2");
        title.textContent = details.title;

        const description = document.createElement("p");
        description.textContent = details.description;

        clubPage.append(title, description);

        // Select the correct club automatically
        clubSelect.value = club;

        // Create individual club questions
        const questionSection = document.createElement("div");

        questionSection.innerHTML = `
            <h3 style="margin-top:30px;">
                About Your ${club} Interests
            </h3>
        `;

        details.questions.forEach(question => {

            const label = document.createElement("label");
            label.textContent = question.label;
            label.htmlFor = question.name;

            let field;

            if (question.type === "select") {

                field = document.createElement("select");

                const firstOption = document.createElement("option");

                firstOption.value = "";
                firstOption.textContent = "Choose an option";

                field.appendChild(firstOption);

                question.options.forEach(option => {

                    const optionElement = document.createElement("option");

                    optionElement.value = option;
                    optionElement.textContent = option;

                    field.appendChild(optionElement);
                });

            
                } else if (question.type === "textarea") {

                    field = document.createElement("textarea");
                    field.placeholder = question.placeholder;

                } else if (question.type === "file") {

                    field = document.createElement("input");
                    field.type = "file";
                    field.accept = question.accept || "";

                } else {

                    field = document.createElement("input");
                    field.type = "text";
                    field.placeholder = question.placeholder;

                }


            field.id = question.name;
            field.name = question.name;
            field.required = question.required !== false;
            // Project upload condition
           if (question.name === "programming_projects") {

           const uploadSection = document.createElement("div");
           uploadSection.style.display = "none";

           uploadSection.innerHTML = `
            <label>Upload your programming project</label>
            <input
                type="file"
                name="programming_project_file"
                accept=".pdf,.zip,.rar"
            >
        `;
        field.addEventListener("change", function () {

            if (this.value === "Yes") {
                uploadSection.style.display = "block";
            } else {
                uploadSection.style.display = "none";
                uploadSection.querySelector("input").value = "";
            }

        });

        questionSection.append(label, field, uploadSection);

    } else {

        field.required = true;
        questionSection.append(label, field);

    }
        });

        // Add questions before the common form
        form.querySelector("#clubQuestions")?.remove();

        questionSection.id = "clubQuestions";

        const submitButton = form.querySelector(
            'button[type="submit"]'
        );
    
        form.insertBefore(questionSection, submitButton);

        clubPage.appendChild(registrationSection);

        showPage("club");
    }

    // Page navigation
    function showPage(page) {

        header.style.display = page === "home" ? "" : "none";

        clubsSection.style.display = page === "home" ? "" : "none";

        mainButtonContainer.style.display =
            page === "home" ? "" : "none";

        selectionPage.style.display =
            page === "selection" ? "" : "none";

        clubPage.style.display =
            page === "club" ? "" : "none";

        registrationSection.style.display =
            page === "club" ? "" : "none";

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    // Form submission
    form.addEventListener("submit", function (event) {

        event.preventDefault();

        if (!form.reportValidity()) return;

        const studentName =
            document.getElementById("student_name").value.trim();

        const selectedClub = clubSelect.value;

        alert(
            "Congratulations, " + studentName + "!\n\n" +
            "Your " + selectedClub +
            " Club registration has been completed successfully."
        );

        form.reset();

        form.querySelector("#clubQuestions")?.remove();

        showPage("home");
    });

    // Start at homepage
    showPage("home");

});
