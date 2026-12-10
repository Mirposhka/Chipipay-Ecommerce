
<!-- Start Shop Newsletter -->
<section class="shop-newsletter section">
    <div class="container">
        <div class="inner-top">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-12">
                    <div class="inner text-center">
                        <h4>Stay in the loop</h4>
                        <p>Get early access to new drops and <span>10% off</span> your first order. No spam.</p>
                        <form action="{{route('subscribe')}}" method="post" class="newsletter-inner">
                            @csrf
                            <input name="email" placeholder="you@example.com" required type="email" aria-label="Email address">
                            <button class="btn" type="submit">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Shop Newsletter -->