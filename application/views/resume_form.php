<?php
$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin'])) {
    redirect('admin/dashboard');
}

?>

<style>
.upload-wrapper {
    /*max-width: 700px;*/
    margin: 40px auto;
}

.upload-box {
    border: 2px dashed #4da3ff;
    border-radius: 12px;
    padding: 50px 20px;
    text-align: center;
    background: #f8fbff;
    cursor: pointer;
    transition: 0.3s ease;
}

.upload-box:hover {
    background: #eef6ff;
    border-color: #007bff;
}

.upload-icon {
    font-size: 60px;
    margin-bottom: 15px;
}

.upload-text {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 15px;
}

.upload-btn {
    background: #111;
    color: #fff;
    border: none;
    padding: 12px 28px;
    border-radius: 30px;
    font-size: 16px;
    cursor: pointer;
    margin-bottom: 15px;
}

.upload-btn:hover {
    background: #333;
}

.upload-info {
    color: #666;
    font-size: 14px;
}

.file-name {
    margin-top: 10px;
    font-weight: 600;
    color: #007bff;
}

.submit-btn {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #007bff;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
}

</style>

<div class="container-fluid">
    
    <div class="row">
        <div class="col-md-12">
            <div class="container">
                               <div class="upload-wrapper">
                    <?php echo form_open_multipart('resume_parse/process'); ?>
                
                        <div class="upload-box" id="dropArea">
                            <input type="file" id="fileInput" name="resume" hidden required accept=".pdf">
                            <div class="upload-content">
                                <div class="upload-icon">📄</div>
                
                                <p class="upload-text">Drag & Drop Resume to Upload</p>
                                
                                <button type="button" id="uploadBtn" class="upload-btn">Upload Resume</button>
                
                                <p class="upload-info">Supported format: PDF Only (Max 2MB)</p>
                
                                <p id="fileName" class="file-name"></p>
                            </div>
                        </div>
                        
                        <button type="submit" id="submitBtn" class="submit-btn"> Submit Resume </button>
                
                    <?php echo form_close(); ?>
                </div>

            </div>
        </div>
        
    </div>
</div>


<script>

const dropArea = document.getElementById("dropArea");
const fileInput = document.getElementById("fileInput");
const fileName = document.getElementById("fileName");
const uploadBtn = document.getElementById("uploadBtn");

// Upload button click
uploadBtn.addEventListener("click", function(e) {
    e.stopPropagation();
    fileInput.click();
});

// Click anywhere in drop area
dropArea.addEventListener("click", () => fileInput.click());

// File selected
fileInput.addEventListener("change", function () {
    if (this.files.length > 0) {
        fileName.textContent = "Selected: " + this.files[0].name;
    }
});

// Drag hover
dropArea.addEventListener("dragover", (e) => {
    e.preventDefault();
    dropArea.style.background = "#e6f0ff";
});

dropArea.addEventListener("dragleave", () => {
    dropArea.style.background = "#f8fbff";
});

// Drop file
dropArea.addEventListener("drop", (e) => {
    e.preventDefault();
    fileInput.files = e.dataTransfer.files;
    fileName.textContent = "Selected: " + e.dataTransfer.files[0].name;
});

</script>
