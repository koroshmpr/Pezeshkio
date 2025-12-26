<form id="custom-registration-form" method="post" class="lg:p-6 my-5 lg:bg-white/70 rounded-xl">
    <?php
    $labelClass = 'block text-black/80 lg:text-gray-400 flex-shrink-0 w-16 text-sm';
    $containerClass = 'mb-4 flex gap-x-2 items-center'; ?>
    <div class="<?= $containerClass; ?>">
        <label class="<?= $labelClass; ?>">نقش:</label>
        <div class="inline-flex items-center gap-5">
            <label class="inline-flex items-center gap-2 text-xl">
                <input type="radio" name="user_role" value="doctor" class="text-blue-500" id="doctor-role-register">
                <span>پزشک</span>
            </label>
            <label class="inline-flex items-center gap-2 text-xl">
                <input type="radio" name="user_role" value="patient" class="text-green-500" id="patient-role-register">
                <span>کاربر</span>
            </label>
        </div>
    </div>
    <div class="<?= $containerClass; ?>">
        <label for="user_first_name" class="<?= $labelClass; ?>">نام:</label>
        <input type="text" name="user_first_name" id="user_first_name_register" required placeholder="علی"
               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl">
    </div>
    <div class="<?= $containerClass; ?>">
        <label for="user_last_name" class="<?= $labelClass; ?>">نام خانوادگی:</label>
        <input type="text" name="user_last_name" id="user_last_name_register" required placeholder="کمالی"
               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl">
    </div>
    <!--    <div class="mb-4">-->
    <!--        <label for="user_phone" class="block text-gray-700">شماره تماس:</label>-->
    <!--        <input type="tel" name="user_phone" id="user_phone" required-->
    <!--               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl">-->
    <!--    </div>-->
    <div class="<?= $containerClass; ?>">
        <label for="user_email" class="<?= $labelClass; ?>">ایمیل:</label>
        <input dir="ltr" type="email" name="user_email" id="user_email_register" required placeholder="example@gmail.com"
               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl font-mono">
    </div>
    <!--    <div class="mb-4" id="doctor-field" style="display: none;">-->
    <!--        <label for="field_of_work" class="block text-gray-700">تخصص:</label>-->
    <!--        <input type="text" name="field_of_work" id="field_of_work"-->
    <!--               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl">-->
    <!--    </div>-->
    <div class="<?= $containerClass; ?>">
        <label for="user_password" class="<?= $labelClass; ?>">رمز عبور:</label>
        <input dir="ltr" type="password" name="user_password" id="user_password_register" required
               class="form-input mt-1 block w-full border-secondary/10 rounded-2xl">
    </div>
    <div class="md:flex md:items-center mb-4">
        <div class="md:w-1/3"></div>
        <label class="md:w-2/3 block text-gray-500 font-bold">
            <input class="mr-2 leading-tight" required type="checkbox">
            <span class="text-sm">
        با <a class="text-secondary font-bold underline" href="/privacy-policy/">قوانین پزشکیو</a> موافقم
      </span>
        </label>
    </div>
    <!--    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" />-->
    <div>
        <input type="submit" name="register" value="ثبت نام"
               class="w-full px-4 py-2 bg-secondary text-white rounded-xl hover:brightness-150 transition-all duration-300 cursor-pointer">
    </div>
</form>
