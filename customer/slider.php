<?php
$slider_result = $conn->query("SELECT * FROM products WHERE is_viral = 1 ORDER BY id DESC LIMIT 4");

if ($slider_result && $slider_result->num_rows > 0):
?>
<div class="slider">
    <div class="slides" id="slides">
        <?php while ($row = $slider_result->fetch_assoc()): ?>
            <div class="slide">
                <div class="slide-left">
                    <span class="badge">Trending Product</span>
                    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p class="brand-line"><?php echo htmlspecialchars($row['brand']); ?></p>
                    <p class="desc"><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="slide-price">$<?php echo number_format($row['price'], 2); ?></div>
                    <div class="slide-actions">
                        <a class="slider-btn" href="product.php?id=<?php echo (int)$row['id']; ?>">View Product</a>
                        <form action="add_to_cart.php" method="POST" class="inline-form">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="slider-btn secondary-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <div class="slide-right">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="slider-nav">
        <button type="button" onclick="prevSlide()">❮</button>
        <button type="button" onclick="nextSlide()">❯</button>
    </div>
</div>

<script>
let currentSlide = 0;
const slides = document.getElementById('slides');
const slideItems = document.querySelectorAll('.slide');
const totalSlides = slideItems.length;

function showSlide(index) {
    if (index >= totalSlides) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = totalSlides - 1;
    } else {
        currentSlide = index;
    }

    slides.style.transform = 'translateX(' + (-currentSlide * 100) + '%)';
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

function prevSlide() {
    showSlide(currentSlide - 1);
}

showSlide(0);
setInterval(nextSlide, 4000);
</script>
<?php endif; ?>