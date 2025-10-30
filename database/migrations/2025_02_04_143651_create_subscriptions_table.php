
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل المهاجرات (إنشاء جدول الاشتراكات).
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->decimal('price', 10, 2); 
            $table->integer('duration'); 
            $table->text('features')->nullable(); 
            $table->timestamps();
 //  name: اسم الاشتراك (مثلاً: "شهري"، "نصف سنوي"، "سنوي").
// price: سعر الاشتراك.
// duration: مدة الاشتراك بالأيام (مثلاً: 30، 180، 365).
// features: وصف المزايا الخاصة بالاشتراك.
        });

        // تعديل جدول المستخدمين وإضافة الاشتراك
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->onDelete('set null');
            $table->timestamp('subscription_expires_at')->nullable(); // تاريخ انتهاء الاشتراك
        });
    }

    /**
     * التراجع عن المهاجرات (حذف التعديلات إذا لزم الأمر).
     */
    public function down(): void
    {
        // حذف العلاقة من جدول المستخدمين
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
            $table->dropColumn(['subscription_id', 'subscription_expires_at']);
        });

        // حذف جدول الاشتراكات
        Schema::dropIfExists('subscriptions');
    }
};
