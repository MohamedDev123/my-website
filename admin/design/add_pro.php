<form action="do_add_pro.php" method="POST" >

    <div class="form-group">
        <label for="name" style="font-weight:bold">
            product name :
        </label>
        <input type="text" class="form-control" name="name">
    </div>

    <div class="form-group">
        <label for="price" style="font-weight:bold">
            price :
        </label>
        <input type="number" class="form-control" name="price">
    </div>

    <div class="form-group">
        <label for="count" style="font-weight:bold">
            count :
        </label>
        <input type="text" class="form-control" name="count">
    </div>

    <div class="form-group">
        <label for="desc" style="font-weight:bold">
            description :
        </label>
        <textarea class="form-control" name="desc" style="height:150px;"></textarea>
    </div>

    <div class="form-group">
        <label for="cat" style="font-weight:bold">
            category :
        </label>
        <select class="form-control" name="cat">
        <?php

        $select_cat="SELECT * FROM cat";
        $result_cat=$conn->query($select_cat);
        foreach($result_cat as $cat){
            ?>
            <option value="<?= $cat["id"] ?>"><?= $cat["name"]?></option>
            <?php
        }
?>

            <option value=""></option>
     
        </select>
    </div>
            
    <div class="form-group">
        <label for="image" style="font-weight:bold">product image:</label>
        <input type="file" class="form-control" name="image" id="image" accept="image/*" onchange="previewImage(event)">
        <br>
        <img id="preview" src="#" alt="No image selected" style="max-height: 200px; display: none;">
    </div>
<!-- 
    <div class="form-group">
        <button type="submit" class="btn btn-primary">Add Product</button>
    </div> -->

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Add Product</button>
    </div>

</form>





<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>