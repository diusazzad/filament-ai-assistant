# Filament AI Assistant 🤖

একটি আধুনিক লারাভেল এবং ফিলামেন্ট প্লাগইন যা আপনার ড্যাশবোর্ডে **Context-Aware AI Assistant** যোগ করে। এটি অফিশিয়াল **Laravel AI SDK** এর মাধ্যমে আপনার ডাটাবেজ বুঝতে পারে এবং ন্যাচারাল ল্যাঙ্গুয়েজে প্রশ্নের উত্তর দিতে পারে।

## 🚀 বৈশিষ্ট্য (Features)
*   **Database Explorer Tool:** এআই আপনার ডাটাবেজের টেবিল এবং ডেটা এনালাইজ করতে পারে।
*   **Natural Language Query:** "How many orders today?" - এধরণের প্রশ্নের উত্তর সরাসরি ড্যাশবোর্ডে।
*   **Senior Architecture:** Domain Driven Design (DDD) এবং Action Class প্যাটার্ন অনুসরণ করা হয়েছে।
*   **Modern UI:** লাইভওয়্যার ভিউ এবং অটো-স্ক্রলিং চ্যাট ইন্টারফেস।

## 🛠 টেকনিক্যাল ডিটেইলস
*   **Laravel 11+**
*   **Filament v3**
*   **OpenAI PHP / Laravel AI SDK**
*   **Pest PHP** (Testing)

## 📦 ইন্সটলেশন (Local Setup)

১. রিপোজিটরি ক্লোন করুন:
```bash
git clone https://github.com/diusazzad/filament-ai-assistant.git
cd filament-ai-assistant
```

২. ডিপেনডেন্সি ইন্সটল করুন:
```bash
composer install
```

৩. এনভায়রনমেন্ট সেটআপ:
```bash
cp .env.example .env
php artisan key:generate
```

৪. ডাটাবেজ এবং এডমিন তৈরি:
```bash
php artisan migrate
php artisan make:filament-user
```

৫. **OpenAI API Key** যোগ করুন:
আপনার `.env` ফাইলে `OPENAI_API_KEY` টি সেট করুন।

## 🏗 আর্কিটেকচার (Senior Approach)
এই প্রোজেক্টটি শুধু একটি প্লাগইন নয়, এটি একটি লার্নিং ম্যাটেরিয়াল।
*   `app/Domains/AIAssistant`: সকল এআই লজিক এখানে (Contracts, Actions, Tools)।
*   `app/Filament/Widgets`: ড্যাশবোর্ড উইজেট।
*   `resources/views/filament/widgets`: উইজেট এর ব্লেন্ড ভিউ।

---
**Created by:** Antigravity (AI) in collaboration with DiuSazzad.
