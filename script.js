function validateForm() {
    let firstName = document.forms["userForm"]["first_name"].value;
    let lastName  = document.forms["userForm"]["last_name"].value;
    let age       = document.forms["userForm"]["age"].value;
    let height    = document.forms["userForm"]["height"].value;

    if (firstName === "" || lastName === "" || age === "" || height === "") {
        alert("Please fill all fields");
        return false;
    }

    if (age <= 0) {
        alert("Age must be greater than 0");
        return false;
    }

    if (height < 50 || height > 250) {
        alert("Enter a valid height");
        return false;
    }

    return confirm("Are you sure you want to add this user?");
}