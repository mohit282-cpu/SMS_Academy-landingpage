<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 64)->index();
            $table->string('title');
            $table->string('subtitle');
            $table->text('description');
            $table->json('highlights');
            $table->string('icon', 64);
            $table->string('badge', 64)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline');
            $table->unsignedInteger('monthly_npr')->default(0);
            $table->unsignedInteger('annual_npr')->default(0);
            $table->string('student_limit', 64);
            $table->string('billing_note')->nullable();
            $table->json('features');
            $table->boolean('is_popular')->default(false);
            $table->string('cta_label', 64)->default('Request Demo');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('author_name');
            $table->string('author_role');
            $table->string('school_name');
            $table->string('location');
            $table->string('metric_badge', 64)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category', 64)->default('General');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('demo_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('school_name');
            $table->string('province', 64)->nullable();
            $table->string('student_count_range', 64)->nullable();
            $table->string('interested_plan', 64)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('source', 64)->default('footer');
            $table->timestamp('subscribed_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('demo_requests');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('pricing_plans');
        Schema::dropIfExists('feature_modules');
    }
};
