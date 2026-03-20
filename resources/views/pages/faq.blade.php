@extends('layouts.app')

@section('title', 'Frequently Asked Questions - FarmTradeX')
@section('description', 'Find answers to common questions about FarmTradeX agricultural commodity trading platform.')

@push('styles')
<style>
    .faq-container {
        padding: 4rem 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .faq-item {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .faq-question {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: between;
        align-items: center;
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .faq-question:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    }

    .faq-answer {
        padding: 2rem;
        color: #374151;
        line-height: 1.7;
        border-top: 1px solid #f1f5f9;
    }

    .faq-toggle {
        width: 30px;
        height: 30px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
        margin-left: auto;
    }

    .faq-item.active .faq-toggle {
        transform: rotate(180deg);
    }

    .search-box {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 3rem;
    }

    .category-filter {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 0.5rem 1.5rem;
        border: 2px solid #e5e7eb;
        border-radius: 2rem;
        background: white;
        color: #6b7280;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .filter-btn:hover,
    .filter-btn.active {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
        text-decoration: none;
    }

    .contact-support {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 1rem;
        padding: 2rem;
        text-align: center;
        margin-top: 3rem;
    }

    .support-btn {
        background: white;
        color: #667eea;
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem 2rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        margin: 0 0.5rem;
    }

    .support-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        color: #667eea;
        text-decoration: none;
    }
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">FAQ</li>
@endsection

@section('content')
<div class="faq-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold mb-3">Frequently Asked Questions</h1>
                    <p class="lead text-muted">Find answers to common questions about FarmTradeX platform</p>
                </div>

                <!-- Search Box -->
                <div class="search-box">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <input type="text" class="form-control form-control-lg" placeholder="Search for answers..."
                                id="faqSearch">
                        </div>
                        <div class="col-md-4 mt-3 mt-md-0">
                            <button class="btn btn-primary-custom btn-lg w-100">
                                <i class="bi bi-search me-2"></i>Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="category-filter justify-content-center">
                    <a href="#" class="filter-btn active" data-category="all">All</a>
                    <a href="#" class="filter-btn" data-category="registration">Registration</a>
                    <a href="#" class="filter-btn" data-category="trading">Trading</a>
                    <a href="#" class="filter-btn" data-category="payments">Payments</a>
                    <a href="#" class="filter-btn" data-category="verification">Verification</a>
                    <a href="#" class="filter-btn" data-category="support">Support</a>
                </div>

                <!-- FAQ Items -->
                <div class="faq-list">
                    @foreach($faqs as $index => $faq)
                    <div class="faq-item" data-category="registration">
                        <div class="faq-question" onclick="toggleFaq({{ $index }})">
                            <span>{{ $faq['question'] }}</span>
                            <div class="faq-toggle">
                                <i class="bi bi-chevron-down"></i>
                            </div>
                        </div>
                        <div class="faq-answer" id="answer-{{ $index }}" style="display: none;">
                            <p>{{ $faq['answer'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Contact Support Section -->
                <div class="contact-support">
                    <h3 class="mb-3">Still have questions?</h3>
                    <p class="mb-4">Our support team is here to help you with any questions or concerns.</p>
                    <div>
                        <a href="{{ route('contact') }}" class="support-btn">Contact Support</a>
                        <a href="{{ route('help.center') }}" class="support-btn">Help Center</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleFaq(index) {
        const faqItem = document.querySelector(`#answer-${index}`).parentElement;
        const answer = document.querySelector(`#answer-${index}`);
        const isActive = faqItem.classList.contains('active');

        // Close all other FAQs
        document.querySelectorAll('.faq-item').forEach(item => {
            item.classList.remove('active');
            item.querySelector('.faq-answer').style.display = 'none';
        });

        // Toggle current FAQ
        if (!isActive) {
            faqItem.classList.add('active');
            answer.style.display = 'block';
        }
    }

    // Category filtering
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            // Update active filter
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const category = this.dataset.category;

            // Filter FAQ items
            document.querySelectorAll('.faq-item').forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                    item.classList.remove('active');
                    item.querySelector('.faq-answer').style.display = 'none';
                }
            });
        });
    });

    // Search functionality
    document.getElementById('faqSearch').addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();

        document.querySelectorAll('.faq-item').forEach(item => {
            const question = item.querySelector('.faq-question span').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

            if (question.includes(searchTerm) || answer.includes(searchTerm) || searchTerm === '') {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
                item.classList.remove('active');
                item.querySelector('.faq-answer').style.display = 'none';
            }
        });
    });
</script>
@endpush