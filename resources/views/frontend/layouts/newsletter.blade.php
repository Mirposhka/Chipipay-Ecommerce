
<!-- Start Shop Newsletter -->
<section class="shop-newsletter section">
    <div class="container">
        <div class="newsletter-card">
            <div class="inner-top">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2 col-12">
                        <div class="inner text-center">
                            <h4>Join the private dispatch</h4>
                            <p>Receive early access to seasonal releases and <span>10% off</span> your first order with code <strong>WELCOME10</strong>.</p>
                            <form action="{{route('subscribe')}}" method="post" class="newsletter-inner">
                                @csrf
                                <input name="email" placeholder="Enter your email address" required type="email" aria-label="Email address">
                                <button class="btn" type="submit">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Shop Newsletter -->