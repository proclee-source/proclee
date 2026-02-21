<?php $this->load->view('front/header'); ?>

<style>
/* ===========================
   Single Blog Page Styling
   =========================== */

.single-blog-page {
    padding: 60px 0;
    background: #fafafa;
    font-family: 'Lato', sans-serif;
    color: #333;
}

/* Banner Section */
.single-blog-page .banner_section {
    background: #f8f8f8;
    padding: 30px 0;
    text-align: center;
}

.single-blog-page .banner_section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 700;
    margin-bottom: 15px;
    color: #222;
}

/* Breadcrumbs */
.single-blog-page .breadcrumb {
    justify-content: center;
    background: transparent;
    padding: 0;
    margin-bottom: 30px;
    list-style: none;
    font-size: 14px;
}

.single-blog-page .breadcrumb li {
    display: inline-block;
    margin: 0 5px;
    color: #888;
    font-weight: 500;
}

.single-blog-page .breadcrumb li::after {
    content: ">";
    margin-left: 5px;
    color: #ccc;
}

.single-blog-page .breadcrumb li:last-child::after {
    content: "";
}

.single-blog-page .breadcrumb li a {
    color: #888;
    text-decoration: none;
    transition: color 0.3s;
}

.single-blog-page .breadcrumb li a:hover {
    color: #ff9800;
}

/* Card Layout for Blog */
.single-blog-page .blog-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 25px;
    margin-bottom: 40px;
}

.single-blog-page .blog-card .post-thumbnail img {
    width: 100%;
    max-height: auto;
    /* object-fit: cover; */
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}

.single-blog-page .blog-card .post-thumbnail img:hover {
    transform: scale(1.02);
}

/* Share + Meta Row */
.single-blog-page .post-meta-share {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

/* Share Buttons */
.single-blog-page .share-btnn {
    display: flex;
    align-items: center;
    gap: 15px;
}

.single-blog-page .share-btnn span {
    font-size: 16px;
    color: #ff9800;
    font-weight: 500;
}

.single-blog-page .share-btnn a {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 36px;
    height: 36px;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: all 0.3s;
    color: #ff9800;
    font-size: 18px;
}

.single-blog-page .share-btnn a:hover {
    transform: scale(1.1);
    color: #e67e22;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

/* Entry Meta (Right Side) */
.single-blog-page .entry-meta {
    font-weight: 500;
    color: #ff9800; /* Same as share button color */
    font-size: 18px;
}

/* Entry Content */
.single-blog-page .entry-content {
    font-size: 18px;
    line-height: 1.8;
    font-family: 'Lato', sans-serif;
    color: #333;
    margin-top: 20px;
}

/* Paragraph spacing */
.single-blog-page .entry-content p {
    margin-bottom: 18px;
}

/* Headings */
.single-blog-page .entry-content h1,
.single-blog-page .entry-content h2,
.single-blog-page .entry-content h3,
.single-blog-page .entry-content h4,
.single-blog-page .entry-content h5,
.single-blog-page .entry-content h6 {
    margin-top: 25px;
    margin-bottom: 15px;
    font-weight: 600;
    line-height: 1.4;
}

/* Lists */
.single-blog-page .entry-content ul,
.single-blog-page .entry-content ol {
    padding-left: 40px;
    margin-bottom: 20px;
}

.single-blog-page .entry-content ul {
    list-style-type: disc;
}

.single-blog-page .entry-content ol {
    list-style-type: decimal;
}

.single-blog-page .entry-content li {
    margin-bottom: 10px;
}

/* Tables */
.single-blog-page .entry-content table {
    border: 1px solid #ccc;
    border-collapse: collapse;
    width: 100% !important;
    margin: 25px 0;
}

.single-blog-page .entry-content table th,
.single-blog-page .entry-content table td {
    border: 1px solid #ccc;
    padding: 12px 15px;
    text-align: left;
}

.single-blog-page .entry-content table tr:nth-child(even) {
    background: #f9f9f9;
}

.single-blog-page .entry-content table tr:hover {
    background: #f1f1f1;
}

/* Blockquotes */
.single-blog-page .entry-content blockquote {
    border-left: 4px solid #ff9800;
    padding-left: 15px;
    margin: 20px 0;
    color: #555;
    font-style: italic;
    background: #fdf2e9;
}

/* Code blocks */
.single-blog-page .entry-content pre,
.single-blog-page .entry-content code {
    background: #f5f5f5;
    color: #d6336c;
    padding: 5px 10px;
    border-radius: 5px;
    font-family: monospace;
}

/* Images */
.single-blog-page .entry-content img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 15px 0;
}

/* Links */
.single-blog-page .entry-content a {
    color: #ff9800;
    text-decoration: underline;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .single-blog-page .entry-content {
        font-size: 16px;
    }
    .single-blog-page .post-meta-share {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>

<section class="banner_section">
    <div class="container">
        <h2><?= htmlspecialchars($single_blog[0]->title, ENT_QUOTES, 'UTF-8') ?></h2>
        <ul class="breadcrumb comman">
            <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
            <li><a href="<?= base_url('blog') ?>">Blogs</a></li>
            <li><?= htmlspecialchars($single_blog[0]->title, ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    </div>
</section>

<section class="full_blogs single-blog-page">
    <div class="container">
        <div class="postdata blog-card">
            <div class="post-thumbnail">
                <img src="<?= strpos($single_blog[0]->blogpic, 'http') === 0 
                    ? $single_blog[0]->blogpic 
                    : base_url("allimgs/home_images/blog/" . $single_blog[0]->blogpic) ?>" 
                alt="<?= htmlspecialchars($single_blog[0]->title, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <!-- Share + Meta Row -->
            <div class="post-meta-share">
                <!-- Share Buttons on Left -->
                <div class="share-btnn">
                    <span>Share:</span>
                    <a target="_blank" href="http://www.facebook.com/sharer.php?u=<?= urlencode(current_url()) ?>"><i class="fa-brands fa-facebook-f"></i></a>
                    <a target="_blank" href="http://twitter.com/share?text=Visit the link &url=<?= urlencode(current_url()) ?>&hashtags=blog,proclee"><i class="fa-brands fa-twitter"></i></a>
                    <a target="_blank" href="http://pinterest.com/pin/create/button/?url=<?= urlencode(current_url()) ?>"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(current_url()) ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>

                <!-- Posted on | Category on Right -->
                <div class="entry-meta">
                    Posted on <time><?= date('d-m-Y', strtotime($single_blog[0]->date1)) ?></time> | 
                    <span><?= htmlspecialchars($single_blog[0]->cat, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <div class="entry-content">
                <?php
                // Add table bootstrap classes
                $content = str_replace('<table', '<table class="table table-bordered table-striped"', $single_blog[0]->content);
                echo $content;
                ?>
            </div>
        </div>
    </div>
</section>
<!-- ===========================
   Contact Section
   =========================== -->
<section class="contact" style="background:#f9f9f9;padding:60px 0;">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<div class="heading">
					<h2>Contact Us</h2>
				</div>

				<?php if (isset($success_message) && !empty($success_message)) { ?>
				<div class="success">
					<h3><?= $success_message; ?> <i class="fa fa-smile"></i></h3>
				</div>
				<?php } ?>

				<?php if (isset($error_message) && !empty($error_message)) { ?>
				<div class="error">
					<h3><?= $error_message; ?> <i class="fa fa-frown"></i></h3>
				</div>
				<?php } ?>

			<form action="<?= base_url('blog/' . $single_blog[0]->id . '/contact') ?>" method="post">

				    <?= csrftoken() ?>
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="text" name="name" placeholder="Name*" required value="<?= isset($success_message)?'':set_value('name') ?>">
							  <?= form_error('name') ?>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="email" name="email" placeholder="Email*" required value="<?= isset($success_message)?'':set_value('email') ?>">
							  <?= form_error('email') ?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="tel" name="phone" placeholder="Phone*" required value="<?= isset($success_message)?'':set_value('phone') ?>">
							  <?= form_error('phone') ?>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="text" name="subject" placeholder="Subject*" required value="<?= isset($success_message)?'':set_value('subject') ?>">
							  <?= form_error('subject') ?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <textarea class="form-control" name="message" placeholder="Message*" rows="6" required><?= isset($success_message)?'':set_value('message') ?></textarea>
							  <?= form_error('message') ?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <button class="btn btn-primary" type="submit">Submit</button>
							</div>
						</div>
					</div>
				</form>
			</div>

			<div class="col-lg-4 colum2">
				<div class="detail_blog">
					<div class="iconbox">
						<img style="height: 40px; width: 40px;" src="<?= base_url('assets/images/call-small.png') ?>">
					</div>
					<div class="content ml-2">
						<h4>Call Us</h4>
						 <p><a href="tel:+917880127123">+91-7880127123</a></p>
					</div>
				</div>

				<div class="detail_blog">
					<div class="iconbox">
						<img style="height: 40px; width: 40px;" src="<?= base_url('assets/images/whatsapp-small.png') ?>">
					</div>
					<div class="content ml-2">
						<h4>WhatsApp Us</h4>
					 <p><a href="https://api.whatsapp.com/send?phone=917880127123">+91-7880127123</a></p>
					</div>
				</div>

				<div class="detail_blog">
					<div class="iconbox">
						<img style="height: 40px; width: 40px;" src="<?= base_url('assets/images/email-small.png') ?>">
					</div>
					<div class="content ml-2">
						<h4>Email Us</h4>
						     <p><a href="mailto:info@proclee.com">info@proclee.com</a></p>
					</div>
				</div>

				<div class="detail_blog">
					<div class="iconbox">
						<img style="height: 62px; margin-left: 9px;" src="<?= base_url('assets/images/address.png') ?>">
					</div>
					<div class="content ml-2">
						<h4 style="margin-left: 9px;">Address</h4>
						 <p style="margin-left: 9px;"><a href="javascript:void(0)">M-183, Gautam Nagar, Bhopal, Madhya Pradesh, India</a></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<?php $this->load->view('front/footer'); ?>
