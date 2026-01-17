// Form validation
function validateForm() {
    const inputs = document.querySelectorAll("input[required]");
    for (let input of inputs) {
        if (!input.value.trim()) {
            alert("Please fill in all fields.");
            return false;
        }
    }
    return true;
}

// Button loading state
function loading(btn) {
    btn.classList.add("loading");
    btn.innerText = "Processing...";
}

// Delete confirmation
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}