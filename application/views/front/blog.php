<?php $this->load->view('templates/header'); ?>

<section class="banner_section">
  <div class="container">
    <h2>Blogs</h2>
    <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= current_url() ?>">Blogs</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="full_blogs">
    <div class="container">
        <div class="row">
            <!-- Blog Section -->
            <div class="col-12 mb-5">
                <div class="row"> 
                    <?php foreach ($blogs as $value): ?>
                        <div class="col-lg-6 col-md-6 mb-4">
                            <div class="blog-2-2-post">
                                
                                <!-- Blog Image -->
                                <div class="blog-left-image">
                                    <a href="<?= base_url('blog/'.$value->slug) ?>"> 
                                       <img src="<?= strpos($value->blogpic, 'http') === 0 
            ? $value->blogpic 
            : base_url('allimgs/home_images/blog/'.$value->blogpic) ?>" 
     alt="<?= htmlspecialchars($value->title, ENT_QUOTES, 'UTF-8') ?>">
                                    </a>
                                </div>

                                <!-- Blog Category -->
                                <div class="tags-posts smalll"><?= $value->cat ?></div>

                                <!-- Blog Title -->
                                <h2>
                                    <a href="<?= base_url('blog/'.$value->slug) ?>"><?= $value->title ?></a>
                                </h2>

                                <!-- Blog Date -->
                            <p class="date-published" style="font-size: 18px; font-weight: 500; color: #013316ff;">
                                <small><?= date('jS F Y', strtotime($value->date1)) ?></small>
                            </p>

                                <!-- Blog Excerpt -->
                                <div class="the_excerpt_post-blog mb-2">
                                    <p>
                                        <?= substr(strip_tags($value->content), 0, 90) ?>...
                                        <a style="color: #ff9800;" href="<?= base_url('blog/'.$value->slug) ?>">
                                            <b>Read More</b>
                                        </a>
                                    </p>
                                </div>

                                <!-- View Button & Social Icons -->
                                <div class="view-post-and-social d-flex justify-content-between align-items-center mt-3">
                                    <div class="btn-view">
                                        <a href="<?= base_url('blog/'.$value->slug) ?>">
                                            <button type="button">View Post</button>
                                        </a>
                                    </div>
                                    <div class="sharebtnnnnn">
                                        <div class="share-btnn d-flex gap-2">
                                            <a target="_blank" href="http://www.facebook.com/sharer.php?u=<?= base_url('blog/'.$value->slug) ?>">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                            <a target="_blank" href="http://twitter.com/share?text=Visit the link&url=<?= base_url('blog/'.$value->slug) ?>&hashtags=blog,proclee">
                                                <i class="fa-brands fa-twitter"></i>
                                            </a>
                                            <a target="_blank" href="http://pinterest.com/pin/create/button/?url=<?= base_url('blog/'.$value->slug) ?>">
                                                <i class="fa-brands fa-pinterest-p"></i>
                                            </a>
                                            <a target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&url=<?= base_url('blog/'.$value->slug) ?>">
                                                <i class="fa-brands fa-linkedin-in"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div> <!-- End blog post -->
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://www.proclee.com/blog/property-legal-verification-services-what-they-cover-and-why-you-need-them"
  },
  "headline": "Property Legal Verification in India | Avoid Hidden Disputes & Secure Your Investment",
  "description": "Buying property in India? Discover how legal verification services uncover hidden loans, ownership issues, and zoning risks protecting your investment from costly surprises. Proclee helps you buy with confidence",
  "author": {
    "@type": "Organization",
    "name": "Proclee",
    "url": "https://www.proclee.com/"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Proclee",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.proclee.com/allimgs/home_images/banner/proclee_trademark_logo_(1)1.webp"
    }
  },
  "datePublished": "2025-11-05",
  "dateModified": "2025-11-07"
}
</script>

<?php $this->load->view('templates/footer'); ?>

