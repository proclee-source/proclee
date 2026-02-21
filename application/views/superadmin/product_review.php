<?php
if(!empty($reviews)){
	foreach($reviews as $review){
?>
<div class="border-bottom pb-3">
	<p class="float-sm-end text-muted font-size-13"><?= date('d F, Y',strtotime($review->reviewdate)) ?></p>
    <div class="badge bg-success mb-2"><i class="mdi mdi-star"></i> <?= $review->rating ?></div>
    <p class="text-muted mb-4"><?= $review->reviews ?></p>
    <div class="d-flex align-items-start">
        <div class="flex-1">
            <h5 class="font-size-15 mb-0"><?= $review->name ?></h5>
        </div>
        <ul class="list-inline product-review-link mb-0">
            <li class="list-inline-item">
                <a href="#"><i class="uil uil-thumbs-up"></i></a>
            </li>
            <li class="list-inline-item">
                <a href="#"><i class="uil uil-comment-alt-message"></i></a>
            </li>
        </ul>
    </div>
</div>
<?php
	}
}else{
?>
<div class="border-bottom pb-3">
	<p class="text-muted mb-4 text-center">No Review</p>
</div>
<?php
}
?>