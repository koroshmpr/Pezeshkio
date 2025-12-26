<?php
function bmi_calculator_shortcode()
{
    ob_start();
    ?>
    <div class="max-w-sm mx-auto p-6 bg-secondary text-white rounded-lg shadow-md text-right" x-data="{
        height: '',
        weight: '',
        bmi: null,
        status: '',
        calculateBMI() {
            if (this.height && this.weight) {
                let heightInMeters = this.height / 100;
                this.bmi = (this.weight / (heightInMeters * heightInMeters)).toFixed(1);
                if (this.bmi < 18.5) this.status = 'کمبود وزن';
                else if (this.bmi < 25) this.status = 'وزن نرمال';
                else if (this.bmi < 30) this.status = 'اضافه وزن';
                else this.status = 'چاقی';
            }
        }
    }">
        <h3 class="text-center mb-4 mt-0 text-lg text-white font-semibold">محاسبه‌گر BMI</h3>

        <label class="block mb-2">قد (سانتی‌متر):</label>
        <input type="number" x-model="height"
               class="w-full p-2 mb-4 text-secondary border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="مثال: 175">

        <label class="block mb-2">وزن (کیلوگرم):</label>
        <input type="number" x-model="weight"
               class="w-full p-2 mb-4 text-secondary border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="مثال: 70">

        <button @click="calculateBMI"
                class="w-full bg-white/20 text-white hover:text-secondary p-2 rounded hover:bg-white">محاسبه BMI
        </button>

        <div x-show="bmi" class="mt-4 text-center">
            <p class="mb-2 text-white/70">شاخص توده بدنی شما: <strong class="text-white" x-text="bmi"></strong></p>
            <p class="text-white/70">وضعیت: <strong class="text-white" x-text="status"></strong></p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('bmi_calculator', 'bmi_calculator_shortcode');