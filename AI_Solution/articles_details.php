<?php 
include('header.php'); 
include('articles_data.php');

// Get the ID from the URL (e.g., article_details.php?id=1)
$id = isset($_GET['id']) ? $_GET['id'] : 1; 

// Check if the article exists in our data file
if (!isset($articles[$id])) {
    echo "<div class='container mt-5 pt-5 text-white'><h2>Article not found.</h2><a href='index.php'>Go Back</a></div>";
    include('footer.php');
    exit;
}

$article = $articles[$id];
?>

<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb for navigation -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-primary text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-secondary">Articles</li>
                </ol>
            </nav>
            
            <!-- Article Image -->
            <img src="<?php echo $article['image']; ?>" class="img-fluid rounded-4 shadow-lg mb-5 w-100" style="height: 400px; object-fit: cover;">
            
           <!-- Title, Author & Category -->
<h1 class="display-4 fw-bold text-white mb-2"><?php echo $article['title']; ?></h1>

<div class="d-flex align-items-center mb-4">
    <div class="text-primary fw-bold small me-3">
        <i class="fa-solid fa-user-pen me-1"></i> <?php echo $article['author']; ?>
    </div>
    <span class="badge bg-primary px-3 py-2"><?php echo $article['category']; ?></span>
</div>

<!-- Full Content (Added nl2br to allow line breaks) -->
<div class="text-light fs-5" style="line-height: 1.8; opacity: 0.9;">
    <?php echo nl2br($article['content']); ?>
</div>
            <hr class="my-5 border-white border-opacity-10">
            
            <!-- Call to Action (CTA) -->
            <div class="bg-dark bg-opacity-50 p-4 rounded-4 border border-primary border-opacity-10 text-center">
                <h4 class="text-white mb-3">Ready to transform your employee experience?</h4>
                <p class="text-secondary mb-4">Contact our Sunderland team to learn more about our AI software.</p>
                <a href="contact.php" class="btn btn-primary px-5 py-3 fw-bold">Get Started</a>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>