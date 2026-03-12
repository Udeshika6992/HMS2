<?php
$page_title = 'Blog';
require_once '../functions.php';

$posts = getAllBlogPosts();
?>
<?php include '../includes/header.php'; ?>

<style>
.blog-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.featured-post {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 50px;
}
.featured-post img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}
.featured-content {
    padding: 40px;
}
.blog-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s;
    height: 100%;
    margin-bottom: 30px;
}
.blog-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.blog-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.blog-content {
    padding: 20px;
}
.blog-meta {
    color: #999;
    font-size: 0.9rem;
    margin-bottom: 10px;
}
.blog-meta i {
    margin-right: 5px;
    color: #667eea;
}
.blog-title {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 10px;
    line-height: 1.4;
}
.blog-excerpt {
    color: #666;
    margin-bottom: 20px;
    line-height: 1.6;
}
.blog-category {
    position: absolute;
    top: 15px;
    left: 15px;
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    z-index: 2;
}
.pagination {
    justify-content: center;
    margin-top: 40px;
}
.page-link {
    color: #667eea;
    border: none;
    margin: 0 5px;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.page-link:hover {
    background: #667eea;
    color: white;
}
.page-item.active .page-link {
    background: #667eea;
    border-color: #667eea;
}
.sidebar-widget {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}
.widget-title {
    color: #667eea;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}
.category-list {
    list-style: none;
    padding: 0;
}
.category-list li {
    margin-bottom: 10px;
}
.category-list a {
    color: #666;
    text-decoration: none;
    display: flex;
    justify-content: space-between;
    transition: color 0.3s;
}
.category-list a:hover {
    color: #667eea;
}
.tag-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.tag {
    background: #f8f9fa;
    color: #666;
    padding: 5px 15px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}
.tag:hover {
    background: #667eea;
    color: white;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="blog-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Health Blog</h1>
        <p class="lead">Stay informed with the latest health tips and medical updates</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <?php if (!empty($posts) && isset($posts[0])): ?>
                <!-- Featured Post -->
                <div class="featured-post">
                    <img src="../assets/images/blog/<?php echo $posts[0]['image'] ?? 'default-blog.jpg'; ?>" alt="<?php echo $posts[0]['title']; ?>">
                    <div class="featured-content">
                        <span class="badge bg-primary mb-3">Featured</span>
                        <h2 class="mb-3"><?php echo $posts[0]['title']; ?></h2>
                        <div class="blog-meta mb-3">
                            <i class="fas fa-user me-3"><?php echo $posts[0]['author_name']; ?></i>
                            <i class="fas fa-calendar me-3"><?php echo formatDate($posts[0]['created_at']); ?></i>
                            <i class="fas fa-folder"><?php echo $posts[0]['category'] ?? 'General'; ?></i>
                        </div>
                        <p class="mb-4"><?php echo substr($posts[0]['content'], 0, 300); ?>...</p>
                        <a href="blog-details.php?id=<?php echo $posts[0]['id']; ?>" class="btn btn-primary">Read More</a>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Blog Grid -->
                <div class="row">
                    <?php 
                    // Skip first post if it was featured
                    $posts_to_show = isset($posts[0]) ? array_slice($posts, 1) : $posts;
                    foreach ($posts_to_show as $post): 
                    ?>
                    <div class="col-md-6">
                        <div class="blog-card">
                            <div style="position: relative;">
                                <img src="../assets/images/blog/<?php echo $post['image'] ?? 'default-blog.jpg'; ?>" alt="<?php echo $post['title']; ?>">
                                <span class="blog-category"><?php echo $post['category'] ?? 'General'; ?></span>
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <i class="fas fa-calendar-alt"></i> <?php echo formatDate($post['created_at']); ?>
                                    <i class="fas fa-user ms-3"></i> <?php echo $post['author_name']; ?>
                                </div>
                                <h4 class="blog-title"><?php echo $post['title']; ?></h4>
                                <p class="blog-excerpt"><?php echo substr($post['excerpt'] ?? $post['content'], 0, 100); ?>...</p>
                                <a href="blog-details.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Search Widget -->
                <div class="sidebar-widget">
                    <h5 class="widget-title">Search</h5>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search articles...">
                        <button class="btn btn-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Categories Widget -->
                <div class="sidebar-widget">
                    <h5 class="widget-title">Categories</h5>
                    <ul class="category-list">
                        <li><a href="#">General Health <span>(12)</span></a></li>
                        <li><a href="#">Nutrition <span>(8)</span></a></li>
                        <li><a href="#">Fitness <span>(6)</span></a></li>
                        <li><a href="#">Mental Health <span>(5)</span></a></li>
                        <li><a href="#">Diseases <span>(10)</span></a></li>
                        <li><a href="#">Medications <span>(7)</span></a></li>
                    </ul>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="sidebar-widget">
                    <h5 class="widget-title">Recent Posts</h5>
                    <?php 
                    $recent_posts = getLatestBlogPosts(5);
                    foreach ($recent_posts as $post): 
                    ?>
                    <div class="d-flex mb-3">
                        <img src="../assets/images/blog/<?php echo $post['image'] ?? 'default-blog.jpg'; ?>" alt="<?php echo $post['title']; ?>" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover; margin-right: 15px;">
                        <div>
                            <h6 class="mb-1"><a href="blog-details.php?id=<?php echo $post['id']; ?>" class="text-decoration-none text-dark"><?php echo $post['title']; ?></a></h6>
                            <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i><?php echo formatDate($post['created_at']); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Tags Widget -->
                <div class="sidebar-widget">
                    <h5 class="widget-title">Popular Tags</h5>
                    <div class="tag-cloud">
                        <a href="#" class="tag">Health</a>
                        <a href="#" class="tag">Wellness</a>
                        <a href="#" class="tag">Diet</a>
                        <a href="#" class="tag">Exercise</a>
                        <a href="#" class="tag">Mental Health</a>
                        <a href="#" class="tag">COVID-19</a>
                        <a href="#" class="tag">Vaccination</a>
                        <a href="#" class="tag">Children</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>