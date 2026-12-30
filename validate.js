const form = document.getElementById("donorForm");

form.addEventListener("submit", function(event) {

    const name = document.getElementById("name")
        .value.trim();

    const blood = document.getElementById("blood")
        .value;

    const phone = document.getElementById("phone")
        .value.trim();

    const city = document.getElementById("city")
        .value.trim();

    const date = document.getElementById("date")
        .value;

    const today = document.getElementById("date")
        .max;

    let error = "";

    if (name === "") {

        error = "Name is required";

    }

    else if (blood === "") {

        error = "Select blood group";

    }

    else if (!/^03[0-9]{9}$/.test(phone)) {

        error = "Phone must be 11 digits starting with 03";

    }

    else if (city === "") {

        error = "City is required";

    }

    else if (date === "") {

        error = "Donation date is required";

    }

    else if (date > today) {

        error = "Future date is not allowed";

    }

    if (error !== "") {

        event.preventDefault();

        alert(error);

    }

});