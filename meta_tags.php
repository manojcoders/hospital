<?php
require_once("ajax/header.php");

if(isset($_POST['metSave'])){
    $menu_id=$_POST['menu_id'];

    
    $upd_title_id=$_POST['upd_title_id'];
    $upd_metadesc_id=$_POST['upd_metadesc_id'];
    $upd_metakey_id=$_POST['upd_metakey_id'];
    $upd_metaauth_id=$_POST['upd_metaauth_id'];
    $upd_canon_id=$_POST['upd_canon_id'];
    $upd_robot_id=$_POST['upd_robot_id'];
    $upd_twitter_title=$_POST['upd_twitter_title'];
    $upd_twitter_desc=$_POST['upd_twitter_desc'];
    $upd_twitter_image=$_POST['upd_twitter_image'];
    $upd_twitter_card=$_POST['upd_twitter_card'];
    $upd_og_title=$_POST['upd_og_title'];
    $upd_og_desc=$_POST['upd_og_desc'];
    $upd_og_image=$_POST['upd_og_image'];
    $upd_og_url=$_POST['upd_og_url'];

    $title_desc=mysqli_real_escape_string($conn, $_POST['title_desc']);

    $metaDesc_name=mysqli_real_escape_string($conn, $_POST['metaDesc_name']);
    $metaDesc_content=mysqli_real_escape_string($conn, $_POST['metaDesc_content']);
    $canon_name=mysqli_real_escape_string($conn, $_POST['canon_name']);
    $canon_content=mysqli_real_escape_string($conn, $_POST['canon_content']);
    $robot_property=mysqli_real_escape_string($conn, $_POST['robot_property']);
    $robot_content=mysqli_real_escape_string($conn, $_POST['robot_content']);
    $twitter_title=mysqli_real_escape_string($conn, $_POST['twitter_title']);
    $twitter_content=mysqli_real_escape_string($conn, $_POST['twitter_content']);
    $twitter_desc=mysqli_real_escape_string($conn, $_POST['twitter_desc']);
    $twitter_image=mysqli_real_escape_string($conn, $_POST['twitter_image']);
    $twitter_card=mysqli_real_escape_string($conn, $_POST['twitter_card']);
    $twitter_desc_content=mysqli_real_escape_string($conn, $_POST['twitter_desc_content']);
    $twitter_image_content=mysqli_real_escape_string($conn, $_POST['twitter_image_content']);
    $twitter_card_content=mysqli_real_escape_string($conn, $_POST['twitter_card_content']);
    $og_title=mysqli_real_escape_string($conn, $_POST['og_title']);
    $og_content=mysqli_real_escape_string($conn, $_POST['og_content']);
    $og_desc=mysqli_real_escape_string($conn, $_POST['og_desc']);
    $og_image=mysqli_real_escape_string($conn, $_POST['og_image']);
    $og_url=mysqli_real_escape_string($conn, $_POST['og_url']);
    $og_desc_content=mysqli_real_escape_string($conn, $_POST['og_desc_content']);
    $og_image_content=mysqli_real_escape_string($conn, $_POST['og_image_content']);
    $og_url_content=mysqli_real_escape_string($conn, $_POST['og_url_content']);
    $metakey_name=mysqli_real_escape_string($conn, $_POST['metakey_name']);
    $metakey_content=mysqli_real_escape_string($conn, $_POST['metakey_content']);
    $metaauth_name=mysqli_real_escape_string($conn, $_POST['metaauth_name']);
    $metaauth_content=mysqli_real_escape_string($conn, $_POST['metaauth_content']);
    
    if($menu_id!=''){
        if($title_desc!=''){
            if($upd_title_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(content, menu_id, tag_id, status) VALUES('$title_desc', '$menu_id', '1', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $titleUpdate = mysqli_query($conn, "UPDATE meta SET content='$title_desc' WHERE meta_id='$upd_title_id'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($metaDesc_name!='' && $metaDesc_content!=''){
            if($upd_metadesc_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$metaDesc_name','$metaDesc_content', '$menu_id', '2', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$metaDesc_content' WHERE meta_id='$upd_metadesc_id'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($canon_name!='' && $canon_content!=''){
            if($upd_canon_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$canon_name','$canon_content', '$menu_id', '3', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$canon_content' WHERE meta_id='$upd_canon_id'") or die(mysqli_error($conn));
                $success_info = "Meta".$upd_metadesc_id." Updated sucessfully!!!";
            }
        }
        if($robot_property!='' && $robot_content!=''){
            if($upd_robot_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(property,content, menu_id, tag_id, status) VALUES('$robot_property','$robot_content', '$menu_id', '4', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$robot_content' WHERE meta_id='$upd_robot_id'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($twitter_title!='' && $twitter_content!=''){
            if($upd_twitter_title==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$twitter_title','$twitter_content', '$menu_id', '5', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$twitter_content' WHERE meta_id='$upd_twitter_title'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($twitter_desc!='' && $twitter_desc_content!=''){
            if($upd_twitter_desc==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$twitter_desc','$twitter_desc_content', '$menu_id', '8', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$twitter_desc_content' WHERE meta_id='$upd_twitter_desc'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($twitter_image!='' && $twitter_image_content!=''){
            if($upd_twitter_image==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$twitter_image','$twitter_image_content', '$menu_id', '9', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$twitter_image_content' WHERE meta_id='$upd_twitter_image'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($twitter_card!='' && $twitter_card_content!=''){
            if($upd_twitter_card==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$twitter_card','$twitter_card_content', '$menu_id', '10', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$twitter_card_content' WHERE meta_id='$upd_twitter_card'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($og_title!='' && $og_content!=''){
            if($upd_og_title==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$og_title','$og_content', '$menu_id', '11', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$og_content' WHERE meta_id='$upd_og_title'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($og_desc!='' && $og_desc_content!=''){
            if($upd_og_desc==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$og_desc','$og_desc_content', '$menu_id', '12', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$og_desc_content' WHERE meta_id='$upd_og_desc'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($og_image!='' && $og_image_content!=''){
            if($upd_og_image==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$og_image','$og_image_content', '$menu_id', '13', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$og_image_content' WHERE meta_id='$upd_og_image'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($og_url!='' && $og_url_content!=''){
            if($upd_og_url==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$og_url','$og_url_content', '$menu_id', '14', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$og_url_content' WHERE meta_id='$upd_og_url'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($metakey_name!='' && $metakey_content!=''){
            if($upd_metakey_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$metakey_name','$metakey_content', '$menu_id', '6', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$metakey_content' WHERE meta_id='$upd_metakey_id'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($metaauth_name!='' && $metaauth_content!=''){
            if($upd_metaauth_id==''){
                $product_insert=mysqli_query($conn, "INSERT INTO meta(name,content, menu_id, tag_id, status) VALUES('$metaauth_name','$metaauth_content', '$menu_id', '7', '1')")or die(mysqli_error($conn));
                $success_info = "Meta added sucessfully!!!";
            }else{
                $metadescUpdate = mysqli_query($conn, "UPDATE meta SET content='$metaauth_content' WHERE meta_id='$upd_metaauth_id'") or die(mysqli_error($conn));
                $success_info = "Meta Updated sucessfully!!!";
            }
        }
        if($title_desc=='' && $metaDesc_name=='' && $metaDesc_content=='' && $metakey_content=='' && $metaauth_content=='' && $metaauth_name=='' && $metakey_name=='' && $canon_name=='' && $canon_content=='' && $alt_content=='' && $robot_property=='' && $robot_content=='' && $twitter_title=='' && $twitter_content=='' && $responsive_name=='' && $responsive_content==''){
           echo $title_desc . "===" . $metaDesc_name . "===" . $metaDesc_content . "===" . $metakey_content . "===" . $metaauth_content . "===" . $metaauth_name . "===" . $metakey_name . "===" . $canon_name . "===" . $canon_content . "===" . $alt_content . "===" . $robot_property . "===" . $robot_content . "===" . $twitter_title . "===" . $twitter_content . "===" . $responsive_name . "===" . $responsive_content;
            $failure_info = "Fill All mandatory fields!!!";
        }
    }
    
}
?>
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <ul class="breadcrumb breadcrumb-style ">
                <li class="breadcrumb-item">
                    <h4 class="page-title m-b-0"> Meta Tags </h4>
                </li>
                <!-- <li class="breadcrumb-item active">Categories</li> -->
            </ul>
            
            <ul class="breadcrumb breadcrumb-style" >
                <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                    <div class="form-group">
                        <label for="language_id">Language</label>
                        <select class="form-control form-select p-2" name="language_id" id="language_id" >
                            <?php
                                $getLanguages = mysqli_query($conn, "SELECT * FROM languages WHERE status='1'") or die(mysqli_error($conn));
                                while($resLanguages = mysqli_fetch_object($getLanguages)){
                            ?>
                            <option <?php if($sessionLanguageID == $resLanguages->language_id){ echo "selected"; } ?> value="<?=$resLanguages->language_id ?>"> <?=$resLanguages->short_name ?> </option>
                            <?php } ?>
                        </select>
                    </div>
                </li>
            </ul>


            <div class="card">    
                <div class="card-header">
                    <h4>Add Meta Tags</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Start Contact Form  -->
                        <div class="col-8">
                            <p class="card-title" id="basic-layout-tooltip"><?php if ($success_info != "") { ?><span style="color: green;font-size: 18px;"><?php echo "$success_info"; ?></span><?php } else { ?><span style="color: red;font-size: 18px;"><?php echo "$failure_info"; ?></span><?php } ?></p>
                            
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label for="menu_id"><b> Choose Menu <span class="text-danger">*</span> </b></label>
                                    <select name="menu_id" id="menu_id" class="form-control">
                                        <option value="">Select Menu </option>
                                        <?php 
                                            $qry_menu = mysqli_query($conn, "SELECT * FROM ui_menus WHERE status='1' ORDER BY ui_menu_id DESC") or die(mysqli_error($conn));
                                            while($res_menu = mysqli_fetch_object($qry_menu)){
                                        ?>
                                                <option value="<?=$res_menu->ui_menu_id;?>"><?=$res_menu->menu_name;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <input type="hidden" name="upd_title_id" id='upd_title_id' value=''>
                                    <label style="margin-top: 10px;"><b>Title</b> <span class="text-danger">*</span> </label>
                                    <input name="title_desc" id="title_desc" placeholder="Title " class="form-control">
                                </div>

                                <div  class="form-group">
                                    <input type="hidden" name="upd_metadesc_id" id='upd_metadesc_id' value=''>
                                    <input type="hidden" name="upd_metakey_id" id='upd_metakey_id' value=''>
                                    <input type="hidden" name="upd_metaauth_id" id='upd_metaauth_id' value=''>

                                    <label style="margin-top: 10px;"><b>Meta description</b>  :</label>
                                    <input name="metaDesc_name" id="metaDesc_name" type="text" value="description" readonly class="form-control" ><br>
                                    <input name="metaDesc_content" id="metaDesc_content" type="text" placeholder="content *" class="form-control" ><br>

                                    <input name="metakey_name" id="metakey_name" type="text" value="keywords" readonly class="form-control" ><br>
                                    <input name="metakey_content" id="metakey_content" type="text" placeholder="content *" class="form-control" ><br>

                                    <input name="metaauth_name" id="metaauth_name" type="text" value="author" readonly class="form-control" ><br>
                                    <input name="metaauth_content" id="metaauth_content" type="text" placeholder="content *" class="form-control" ><br>
                                </div>

                                <div class="form-group">
                                    <input type="hidden" name="upd_canon_id" id='upd_canon_id' value=''>
                                    <label style="margin-top: 10px;"><b>Canonical</b>  :</label><br>
                                    <input name="canon_name" id="canon_name" type="text" value="canonical" readonly class="form-control" ><br>
                                    <input name="canon_content" id="canon_content" type="text" placeholder="href *" class="form-control" ><br>
                                </div>

                                <!-- <div class="form-group">
                                    <input type="hidden" name="upd_Alt_id" id='upd_Alt_id' value=''>
                                    <label style="margin-top: 10px;"><b>Alternative text (Alt)</b>  :</label><br>
                                    <input name="alt_content" id="alt_content" type="text" placeholder="Alt *" class="form-control" ><br>
                                </div> -->

                                <div  class="form-group">
                                    <input type="hidden" name="upd_robot_id" id='upd_robot_id' value=''>
                                    <label style="margin-top: 10px;"><b>Robots</b>  :</label><br>
                                    <input name="robot_property" id="robot_property" type="text" value="robots" readonly class="form-control" ><br>
                                    <input name="robot_content" id="robot_content" type="text" placeholder="content *" class="form-control" ><br>
                                </div>

                                <div  class="form-group">
                                    <input type="hidden" name="upd_twitter_title" id='upd_twitter_title' value=''>
                                    <input type="hidden" name="upd_twitter_desc" id='upd_twitter_desc' value=''>
                                    <input type="hidden" name="upd_twitter_image" id='upd_twitter_image' value=''>
                                    <input type="hidden" name="upd_twitter_card" id='upd_twitter_card' value=''>

                                    <label style="margin-top: 10px;"><b>Social Media Meta Tags (Twitter Cards)</b>  :</label><br>
                                    <input name="twitter_title" id="twitter_title" type="text" value="twitter:title" readonly class="form-control" ><br>
                                    <input name="twitter_content" id="twitter_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="twitter_desc" id="twitter_desc" type="text" value="twitter:description" readonly class="form-control" ><br>
                                    <input name="twitter_desc_content" id="twitter_desc_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="twitter_image" id="twitter_image" type="text" value="twitter:image" readonly class="form-control" ><br>
                                    <input name="twitter_image_content" id="twitter_image_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="twitter_card" id="twitter_card" type="text" value="twitter:card" readonly class="form-control" ><br>
                                    <input name="twitter_card_content" id="twitter_card_content" type="text" placeholder="content *" class="form-control" ><br><br>
                                </div>

                                <div class="form-group">
                                    <input type="hidden" name="upd_og_title" id='upd_og_title' value=''>
                                    <input type="hidden" name="upd_og_desc" id='upd_og_desc' value=''>
                                    <input type="hidden" name="upd_og_image" id='upd_og_image' value=''>
                                    <input type="hidden" name="upd_og_url" id='upd_og_url' value=''>

                                    <label style="margin-top: 10px;"><b>Social Media Meta Tags (og Cards)</b>  :</label><br>
                                    <input name="og_title" id="og_title" type="text" value="og:title" readonly class="form-control" ><br>
                                    <input name="og_content" id="og_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="og_desc" id="og_desc" type="text" value="og:description" readonly class="form-control" ><br>
                                    <input name="og_desc_content" id="og_desc_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="og_image" id="og_image" type="text" value="og:image" readonly class="form-control" ><br>
                                    <input name="og_image_content" id="og_image_content" type="text" placeholder="content *" class="form-control" ><br><br>

                                    <input name="og_url" id="og_url" type="text" value="og:url" readonly class="form-control" ><br>
                                    <input name="og_url_content" id="og_url_content" type="text" placeholder="content *" class="form-control" ><br>
                                </div>
                                
                                <!-- <div class="form-group">
                                    <input type="hidden" name="upd_Resp_id" id='upd_Resp_id' value=''>
                                    <label style="margin-top: 10px;"><b>Responsive Design</b>  :</label><br>
                                    <input name="responsive_name" id="responsive_name" type="text" placeholder="Name *" class="form-control"  ><br><br>
                                    <input name="responsive_content" id="responsive_content" type="text" placeholder="content *" class="form-control" ><br>
                                </div> -->
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col">
                                            <button type="submit" class="btn btn-primary" name="metSave" id="metSave" >Submit</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        <!-- End Contact Form  -->
                        </div>
                </div>
            </div>

        </section>


    </div>


<?php require_once("ajax/footer.php") ?>

<script>
        

        $('#menu_id').change(function(){
            var menu_id = this.value;
            $.ajax({
                url:'ajax/getMetaData.php',
                type:'POST',
                dataType : "json",
                data:{'menu_id':menu_id},
                success:function(e){
                    if(e==null){
                        // alert(JSON.stringify(e));
                        emptyInputs()
                    }
                    for (let i = 0; i < e.length; i++) {
                            if(e[i].tag_id == '1'){
                                $('#upd_title_id').val(e[i].meta_id);
                                $('#title_desc').val(e[i].content);
                            }
                            if(e[i].tag_id == '2'){
                                $('#upd_metadesc_id').val(e[i].meta_id);
                                // $('#metaDesc_name').val(e[i].name);
                                $('#metaDesc_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '3'){
                                $('#upd_canon_id').val(e[i].meta_id);
                                // $('#canon_name').val(e[i].name);
                                $('#canon_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '4'){
                                $('#upd_robot_id').val(e[i].meta_id);
                                // $('#robot_property').val(e[i].property);
                                $('#robot_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '5'){
                                $('#upd_twitter_title').val(e[i].meta_id);
                                // $('#twitter_title').val(e[i].name);
                                $('#twitter_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '6'){
                                $('#upd_metakey_id').val(e[i].meta_id);
                                // $('#metakey_name').val(e[i].name);
                                $('#metakey_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '7'){
                                $('#upd_metaauth_id').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#metaauth_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '8'){
                                $('#upd_twitter_desc').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#twitter_desc_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '9'){
                                $('#upd_twitter_image').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#twitter_image_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '10'){
                                $('#upd_twitter_card').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#twitter_card_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '11'){
                                $('#upd_og_title').val(e[i].meta_id);
                                // $('#twitter_title').val(e[i].name);
                                $('#og_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '12'){
                                $('#upd_og_desc').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#og_desc_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '13'){
                                $('#upd_og_image').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#og_image_content').val(e[i].content);
                            }
                            if(e[i].tag_id == '14'){
                                $('#upd_og_url').val(e[i].meta_id);
                                // $('#metaauth_name').val(e[i].name);
                                $('#og_url_content').val(e[i].content);
                            }
                            
                        }
                },
                error: function(err) {
                    console.log(err);
                }
            });
            
        });


        function emptyInputs() {
            $('#title_desc').val('');
            $('#upd_title_id').val('');
            $('#upd_metadesc_id').val('');
            $('#upd_metakey_id').val('');
            $('#upd_metaauth_id').val('');
            $('#metaDesc_content').val('');
            $('#metakey_content').val('');
            $('#metaauth_content').val('');
            $('#upd_canon_id').val('');
            $('#canon_content').val('');            
            $('#upd_robot_id').val('');
            $('#robot_content').val('');
            $('#upd_twitter_title').val('');
            $('#upd_twitter_desc').val('');
            $('#upd_twitter_image').val('');
            $('#upd_twitter_card').val('');
            $('#twitter_content').val('');
            $('#twitter_desc_content').val('');
            $('#twitter_image_content').val('');            
            $('#twitter_card_content').val('');
            $('#og_content').val('');
            $('#og_desc_content').val('');
            $('#og_image_content').val('');            
            $('#og_url_content').val('');
            $('#upd_og_title').val('');
            $('#upd_og_desc').val('');
            $('#upd_og_image').val('');
            $('#upd_og_url').val('');
        }


    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>