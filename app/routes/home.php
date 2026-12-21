<?php
    $data['username'] = '<script>alert("hello world");</script>';

?>

{{ not_found }}

<div class="container">
    <section class="hero">
        <h1><span class="text-italic">Tiny</span> framework for <span class="text-italic">tiny</span> projects</h1>

        <p>Jumpstart your projects with <span class="badge-primary">Q.PHP</span> Speed up your workflow. Achieve more with less.</p>

        <div class="actions">
            <a href="/auth/sign-in" class="button">Account</a>
            <a href="/documentation" class="button">Read documentation <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>
</div>

@{{ username }}

<div class="container">
	<div class="features">
	    <div class="features-grid">
			<div class="feature">
			    <h2 class="feature-title">Intuitive by default</h2>
				<p class="feature-description">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, nostrum?</p>
			</div>
			<div class="feature">
			    <h2 class="feature-title">Feature title</h2>
				<p class="feature-description">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, nostrum?</p>
			</div>
			<div class="feature">
			    <h2 class="feature-title">Feature title</h2>
				<p class="feature-description">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, nostrum?</p>
			</div>
			<div class="feature">
			    <h2 class="feature-title">Feature title</h2>
				<p class="feature-description">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, nostrum?</p>
			</div>
		</div>
	</div>
</div>
