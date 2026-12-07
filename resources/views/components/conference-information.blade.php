<section class="event-benefits" id="information">
  <div class="event-container">
    <h2 class="event-heading" data-lower-words>Conference information</h2>
    <div class="benefits-grid" data-lower-reveal>
      <article>
        <div class="benefit-icon"><x-heroicon-o-ticket aria-hidden="true" /></div>
        <h3>Registration packages</h3>
        <p><a href="{{ route('registration.fees') }}">View delegate categories and fees</a></p>
      </article>
      <article>
        <div class="benefit-icon"><x-heroicon-o-document-text aria-hidden="true" /></div>
        <h3>For authors</h3>
        <p><a href="{{ route('conference.guide', ['topic'=>'authors']) }}">Read paper registration requirements</a></p>
      </article>
      <article>
        <div class="benefit-icon"><x-heroicon-o-map-pin aria-hidden="true" /></div>
        <h3>Staying in Hanoi</h3>
        <p><a href="{{ route('conference.guide', ['topic'=>'travel']) }}">Explore travel and accommodation information</a></p>
      </article>
    </div>
  </div>
</section>
