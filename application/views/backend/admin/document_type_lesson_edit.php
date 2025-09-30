<div class="form-group">
    <label for="document_type"><?php echo get_phrase('document_type'); ?></label>
    <select class="form-control select2" data-toggle="select2" name="lesson_type" id="lesson_type" required onchange="validateFileUpload()">
        <option value=""><?php echo get_phrase('select_type_of_document'); ?></option>
        <option value="other-txt"    <?php if($lesson_details['attachment_type'] == 'txt')    echo 'selected'; ?>><?php echo get_phrase('text_file'); ?></option>
        <option value="other-pdf"    <?php if($lesson_details['attachment_type'] == 'pdf')    echo 'selected'; ?>><?php echo get_phrase('pdf_file'); ?></option>
        <option value="other-doc"    <?php if($lesson_details['attachment_type'] == 'doc')    echo 'selected'; ?>><?php echo get_phrase('document_file'); ?></option>
    </select>
</div>

<div class="form-group">
    <label> <?php echo get_phrase('attachment'); ?> <span style="color: red;font-size: 1.2em;">*</span></label>
    <div class="input-group">
        <div class="custom-file">
            <input type="file" class="custom-file-input" id="attachment" name="attachment" onchange="handleFileChange(this)" required> 
            <label class="custom-file-label" for="attachment"><?php echo get_phrase('attachment'); ?></label>
        </div>
    </div>
    <small id="fileError" class="text-danger" style="display: none;">The uploaded file does not match the selected document type. Please upload the correct file type.</small>
</div>

<script>

    function handleFileChange(input) {
       validateFileUpload();
       changeTitleOfImageUploader(input); 
    }
    
    function validateFileUpload() {
        
        var selectedType = document.getElementById("lesson_type").value;
        var input = document.getElementById("attachment");
        var file = input.files[0];
        
        var fileError = document.getElementById("fileError");
        var addButton = document.getElementById("addButton");  
        fileError.style.display = "none";  
        if (addButton) addButton.style.display = "inline"; 
        
        if (file) {
            var fileExtension = file.name.split('.').pop().toLowerCase();
            var validExtensions = [];
            if (selectedType === "other-txt") {
                validExtensions = ["txt"];
            } else if (selectedType === "other-pdf") {
                validExtensions = ["pdf"];
            } else if (selectedType === "other-doc") {
                validExtensions = ["doc", "docx"];
             }
            
            if (validExtensions.indexOf(fileExtension) === -1) {
                fileError.style.display = "inline";  
                if (addButton) addButton.style.display = "none";
            } else {
                fileError.style.display = "none";  
                if (addButton) addButton.style.display = "inline";
            }
        } else {
            fileError.style.display = "none";
            if (addButton) addButton.style.display = "inline";
        }
    }
    
    document.getElementById("lesson_type").addEventListener("change", validateFileUpload);
    document.getElementById("attachment").addEventListener("change", validateFileUpload);
</script>


