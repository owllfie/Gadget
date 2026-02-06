let cropper;
const photoInput = document.getElementById('productPhotoInput');
const imageToCrop = document.getElementById('imageToCrop');
const cropperContainer = document.getElementById('cropperContainer');
const btnCropApply = document.getElementById('btnCropApply');
const finalPhotoData = document.getElementById('finalPhotoData');

photoInput.addEventListener('change', function (e) {
    const files = e.target.files;
    if (files && files.length > 0) {
        const reader = new FileReader();
        reader.onload = function (event) {
            imageToCrop.src = event.target.result;
            cropperContainer.style.display = 'block';

            if (cropper) cropper.destroy();
            
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 1, 
                viewMode: 1,
            });
        };
        reader.readAsDataURL(files[0]);
    }
});

btnCropApply.addEventListener('click', function () {
    if (!cropper) return;

    const canvas = cropper.getCroppedCanvas({
        width: 600,
        height: 600
    });

    finalPhotoData.value = canvas.toDataURL('image/jpeg', 0.8);
    
    btnCropApply.innerText = "✓ Photo Ready";
    btnCropApply.style.backgroundColor = "#28a745";
    cropperContainer.style.opacity = "0.5";
});

document.addEventListener('reset-image-uploader', function() {
    photoInput.value = "";
    finalPhotoData.value = "";
    imageToCrop.src = "";
    cropperContainer.style.display = 'none';
    
    if (cropper) {
        cropper.destroy();
        cropper = null;
    }
    
    btnCropApply.innerText = "Confirm Crop";
    btnCropApply.style.backgroundColor = ""; 
    btnCropApply.style.removeProperty('background-color'); // Ensure return to CSS default or specific color if needed
    btnCropApply.classList.remove('btn-success'); // Assuming bootstrap/custom class might use this
    cropperContainer.style.opacity = "1";
});


// --- Edit Modal Cropper ---

let cropperEdit;
const photoInputEdit = document.getElementById('edit_foto');
const imageToCropEdit = document.getElementById('imageToCropEdit');
const cropperContainerEdit = document.getElementById('cropperContainerEdit');
const btnCropApplyEdit = document.getElementById('btnCropApplyEdit');
const finalPhotoDataEdit = document.getElementById('finalPhotoDataEdit');
const previewFoto = document.getElementById('preview_foto');

if (photoInputEdit) {
    photoInputEdit.addEventListener('change', function (e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function (event) {
                imageToCropEdit.src = event.target.result;
                cropperContainerEdit.style.display = 'block';
                
                // Hide current preview while cropping
                if(previewFoto) previewFoto.style.display = 'none';

                if (cropperEdit) cropperEdit.destroy();
                
                cropperEdit = new Cropper(imageToCropEdit, {
                    aspectRatio: 1, 
                    viewMode: 1,
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });
}

if (btnCropApplyEdit) {
    btnCropApplyEdit.addEventListener('click', function () {
        if (!cropperEdit) return;

        const canvas = cropperEdit.getCroppedCanvas({
            width: 600,
            height: 600
        });

        finalPhotoDataEdit.value = canvas.toDataURL('image/jpeg', 0.8);
        
        // Show preview of cropped image
        if(previewFoto) {
           previewFoto.src = finalPhotoDataEdit.value;
           previewFoto.style.display = 'block';
        }

        btnCropApplyEdit.innerText = "✓ Photo Ready";
        btnCropApplyEdit.style.backgroundColor = "#28a745";
        cropperContainerEdit.style.opacity = "0.5";
    });
}

document.addEventListener('reset-edit-image-uploader', function() {
    if(photoInputEdit) photoInputEdit.value = "";
    if(finalPhotoDataEdit) finalPhotoDataEdit.value = "";
    if(imageToCropEdit) imageToCropEdit.src = "";
    if(cropperContainerEdit) cropperContainerEdit.style.display = 'none';
    
    if (cropperEdit) {
        cropperEdit.destroy();
        cropperEdit = null;
    }
    
    if(btnCropApplyEdit) {
        btnCropApplyEdit.innerText = "Confirm Crop";
        btnCropApplyEdit.style.backgroundColor = "";
        btnCropApplyEdit.style.removeProperty('background-color');
        cropperContainerEdit.style.opacity = "1";
    }
});