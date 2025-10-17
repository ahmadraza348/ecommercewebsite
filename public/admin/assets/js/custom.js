// Upload profile image with preview

function previewFile() {
    var preview = document.getElementById("imagePreview");
    var file = document.getElementById("imageUpload").files[0];
    var reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
    };

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = "frontend/img/no-profile.png";
    }
}

// inventory images upload

document
    .getElementById("front-image-upload")
    .addEventListener("change", function (e) {
        var imagePreview = document.getElementById("front-image-preview");
        imagePreview.innerHTML = ""; // Clear previous preview

        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.createElement("img");
                img.setAttribute("src", e.target.result);
                img.setAttribute("class", "img-fluid");
                img.setAttribute("width", "100");
                img.setAttribute("height", "100");
                imagePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
document
    .getElementById("back-image-upload")
    .addEventListener("change", function (e) {
        var imagePreview = document.getElementById("back-image-preview");
        imagePreview.innerHTML = ""; // Clear previous preview

        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.createElement("img");
                img.setAttribute("src", e.target.result);
                img.setAttribute("class", "img-fluid");
                img.setAttribute("width", "100");
                img.setAttribute("height", "100");
                imagePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });

// create  keyowords field (one by one)

// validate description words length
