<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Request a booking</h1>
  <p class="answer">Choose a trip and a start date, and we will check permits and places to stay for you. Nothing is booked, and there is nothing to pay, until you agree to our reply.</p>
</section>
<section class="wrap two">
  <form class="main form" action="/enquiry.php" method="post" data-subject="Booking request" data-wa="<?= $whatsapp ?>" data-mail="<?= e($site['email']) ?>">
    <input type="hidden" name="kind" value="booking">
    <p><label for="f-trip">Trip</label><select id="f-trip" name="trip" required>
      <option value="">Choose a trip</option>
<?php foreach ($safaris as $t): ?>
      <option value="<?= $t['slug'] ?>"><?= e($t['title']) ?></option>
<?php endforeach ?>
      <option value="custom">A trip made for me</option>
    </select></p>
    <div class="row">
      <p><label for="f-start">Start date</label><input id="f-start" name="start" type="date" required></p>
      <p class="checks"><label><input type="checkbox" name="flexible" value="yes"> My dates can move by a few days</label></p>
    </div>
    <div class="row">
      <p><label for="f-adults">Adults</label><input id="f-adults" name="adults" type="number" inputmode="numeric" min="1" max="50" value="2" required></p>
      <p><label for="f-children">Children under 15</label><input id="f-children" name="children" type="number" inputmode="numeric" min="0" max="50" value="0"></p>
    </div>
    <div class="row">
      <p><label for="f-lives">Where do the travellers live?</label><select id="f-lives" name="lives" required>
        <option value="">Choose one</option>
        <option value="abroad">Outside Uganda</option>
        <option value="resident">Foreign resident in Uganda</option>
        <option value="eac">East African citizen</option>
      </select></p>
      <p><label for="f-country">Country</label><input id="f-country" name="country" autocomplete="country-name" maxlength="60"></p>
    </div>
    <div class="row">
      <p><label for="f-name">Your name</label><input id="f-name" name="name" autocomplete="name" required maxlength="100"></p>
      <p><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required maxlength="150"></p>
    </div>
    <p><label for="f-phone">Phone or WhatsApp, with country code, if you like</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></p>
    <p><label for="f-msg">Anything else we should know?</label><textarea id="f-msg" name="message" rows="4" maxlength="4000"></textarea></p>
    <p class="hp" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></p>
    <p><button class="btn" type="submit">Send booking request</button></p>
    <div class="result" role="status"></div>
    <p class="note">Please do not send passport or card details here. See <a href="/privacy/">privacy</a>.</p>
  </form>
  <aside>
    <?= part('contact') ?>
    <h2>What happens next</h2>
    <ol>
      <li>You get a reference number straight away.</li>
      <li>We check permits and places to stay for your dates.</li>
      <li>We reply with the route and the price. You decide.</li>
    </ol>
    <h2>Gorillas and chimpanzees</h2>
    <p>Trekkers must be at least 15 for gorillas, and permit prices depend on where each person lives. That is why we ask.</p>
    <h2>Still deciding?</h2>
    <p><a href="/plan/">Send an enquiry instead</a> and tell us roughly what you want.</p>
  </aside>
</section>
