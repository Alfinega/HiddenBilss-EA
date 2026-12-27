<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Plan a trip</h1>
  <p class="answer">Fill in what you know and leave the rest. Only your name, email and message are needed. If you already have a trip and a date, <a href="/book/">request a booking</a>.</p>
</section>
<section class="wrap two">
  <form class="main form" action="/enquiry.php" method="post" data-subject="Safari enquiry" data-wa="<?= $whatsapp ?>" data-mail="<?= e($site['email']) ?>">
    <div class="row">
      <p><label for="f-name">Your name</label><input id="f-name" name="name" autocomplete="name" required maxlength="100"></p>
      <p><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required maxlength="150"></p>
    </div>
    <div class="row">
      <p><label for="f-phone">Phone or WhatsApp, if you like</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></p>
      <p><label for="f-when">When do you want to travel?</label><input id="f-when" name="when" maxlength="100" placeholder="For example, late June"></p>
    </div>
    <div class="row">
      <p><label for="f-who">Who is coming?</label><input id="f-who" name="who" maxlength="150" placeholder="For example, 2 adults and a 9-year-old"></p>
      <p><label for="f-trip">Trip you have in mind</label><select id="f-trip" name="trip">
        <option value="">Not sure yet</option>
<?php foreach ($safaris as $t): ?>
        <option value="<?= $t['slug'] ?>"><?= e($t['title']) ?></option>
<?php endforeach ?>
      </select></p>
    </div>
    <fieldset>
      <legend>What do you need most?</legend>
      <div class="checks">
<?php foreach ($needs as $n): ?>
        <label><input type="checkbox" name="need" value="<?= e($n['label']) ?>"> <?= e($n['label']) ?></label>
<?php endforeach ?>
      </div>
    </fieldset>
    <p><label for="f-msg">Tell us about the trip</label><textarea id="f-msg" name="message" rows="6" required maxlength="4000"></textarea></p>
    <p class="hp" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></p>
    <p><button class="btn" type="submit">Send enquiry</button></p>
    <div class="result" role="status"></div>
    <p class="note">We use these details only to reply to you. See <a href="/privacy/">privacy</a>.</p>
  </form>
  <aside>
<?php if ($whatsapp || $site['phone'] || $site['email']): ?>
    <h2>Rather talk?</h2>
    <ul>
<?php if ($whatsapp): ?>
      <li><a href="<?= $whatsapp ?>">WhatsApp us</a></li>
<?php endif; if ($site['phone']): ?>
      <li><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>">Call <?= e($site['phone']) ?></a></li>
<?php endif; if ($site['email']): ?>
      <li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
<?php endif ?>
    </ul>
<?php endif ?>
    <h2>What happens next</h2>
    <ol>
      <li>We read your message and reply with questions or a first draft.</li>
      <li>You change what you like.</li>
      <li>We check permit dates before you pay for anything.</li>
    </ol>
    <p>Gorilla permits for June to September and December to February go first. If those are your months, tell us early.</p>
  </aside>
</section>
