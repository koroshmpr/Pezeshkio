<form id="custom-login-form" method="post"
      class="lg:p-6 my-5 lg:bg-white/60 rounded-xl">
    <?php
    $labelClass = 'block text-black/80 lg:text-gray-400 flex-shrink-0 w-16 text-base';
    $containerClass = 'mb-4 flex gap-x-2 items-center';
    ?>
    <div class="<?= $containerClass; ?>">
        <label for="user_role" class="<?= $labelClass; ?>">نقش:</label>
        <div class="inline-flex items-center gap-5">
            <label class="inline-flex items-center gap-2 text-xl">
                <input type="radio" name="user_role" value="doctor" class="text-blue-500" id="doctor-role">
                <span>پزشک</span>
            </label>
            <label class="inline-flex items-center gap-2 text-xl">
                <input type="radio" name="user_role" value="patient" class="text-green-500" id="patient-role">
                <span>کاربر</span>
            </label>
        </div>
    </div>

    <div class="<?= $containerClass; ?>">
        <label for="user_email" class="<?= $labelClass; ?>">ایمیل:</label>
        <input dir="ltr" type="email" name="user_email" id="user_email" required
               class="form-input mt-1 block w-full border-secondary/10 rounded-xl font-mono">
    </div>
    <div class="<?= $containerClass; ?>">
        <label for="user_password" class="<?= $labelClass; ?>">رمز عبور:</label>
        <input dir="ltr" type="password" name="user_password" id="user_password" required
               class="form-input mt-1 block w-full border-secondary/10 rounded-xl">
    </div>
    <div>
        <input type="submit" name="wp-submit" id="wp-submit" value="ورود"
               class="w-full px-4 py-2 bg-secondary text-white rounded-xl hover:brightness-150 transition-all duration-300 cursor-pointer">
    </div>
</form>
