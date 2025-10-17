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
