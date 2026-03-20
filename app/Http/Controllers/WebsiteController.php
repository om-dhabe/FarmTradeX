<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class WebsiteController extends Controller
{
        /**
     * Show the application dashboard.
     */
    public function index()
    {
        return view('pages.home');
    }

    /**
     * Handle career application submission.
     */
    public function careerApply(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'experience' => 'required|string',
            'resume' => 'required|file|mimes:pdf|max:5120', // 5MB max
            'cover_letter' => 'nullable|string|max:2000',
            'linkedin_profile' => 'nullable|url|max:255',
        ]);

        // Store the resume file
        $resumePath = $request->file('resume')->store('resumes', 'public');

        // Here you would typically save to database and send notification emails
        // For now, we'll just redirect with success message

        return redirect()->route('career')->with('success', 'Your application has been submitted successfully. We will contact you soon!');
    }

    /**
     * Handle import/export inquiry submission.
     */
    public function importExportInquiry(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'service_type' => 'required|in:export,import,both',
            'product_category' => 'required|string|max:255',
            'product_details' => 'required|string|max:1000',
            'quantity' => 'nullable|string|max:255',
            'target_countries' => 'nullable|string|max:255',
            'timeline' => 'nullable|string',
            'budget' => 'nullable|string',
            'additional_info' => 'nullable|string|max:1000',
            'agree_terms' => 'required|accepted',
        ]);

        // Here you would typically save to database and send notification emails
        // For now, we'll just redirect with success message

        return redirect()->route('import-export')->with('success', 'Your inquiry has been submitted successfully. Our team will contact you within 24 hours!');
    }

    /**
     * Handle national distributorship application submission.
     */
    public function nationalDistributorshipApply(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|string|max:100',
            'gst_number' => 'nullable|string|size:15',
            'business_experience' => 'required|string',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'investment_capacity' => 'required|string',
            'preferred_territory' => 'required|string',
            'motivation' => 'required|string|max:1000',
            'additional_info' => 'nullable|string|max:1000',
            'business_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'identity_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'agree_terms' => 'required|accepted',
        ]);

        // Store uploaded files
        $businessProofPath = null;
        $identityProofPath = null;

        if ($request->hasFile('business_proof')) {
            $businessProofPath = $request->file('business_proof')->store('distributorship/business_proofs', 'public');
        }

        if ($request->hasFile('identity_proof')) {
            $identityProofPath = $request->file('identity_proof')->store('distributorship/identity_proofs', 'public');
        }

        // Here you would typically save to database and send notification emails
        // For now, we'll just redirect with success message

        return redirect()->route('national-distributorship')->with('success', 'Your distributorship application has been submitted successfully. Our team will review and contact you soon!');
    }

    /**
     * Handle help center ticket submission.
     */
    public function helpCenterTicket(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,medium,high,urgent',
            'order_number' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // Store attachment if provided
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support_tickets', 'public');
        }

        // Generate ticket number
        $ticketNumber = 'TICKET' . strtoupper(uniqid());

        // Here you would typically save to database and send notification emails
        // For now, we'll just redirect with success message

        return redirect()->route('help-center')->with('success', "Your support ticket has been submitted successfully. Ticket Number: {$ticketNumber}. We will respond within 24 hours!");
    }

    /**
     * Display the about us page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display the contact us page.
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function postContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Here you would typically save to database and/or send email
        // For now, we'll just redirect back with success message

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }

    /**
     * Display all product categories.
     */
    public function categories()
    {
        $categories = Category::with(['subCategories' => function($query) {
            $query->where('active', true)
                  ->whereNull('deleted_at')
                  ->orderBy('order')
                  ->orderBy('sub_category_name');
        }])
        ->where('active', true)
        ->whereNull('deleted_at')
        ->withCount(['subCategories' => function($query) {
            $query->where('active', true)->whereNull('deleted_at');
        }])
        ->orderBy('order')
        ->orderBy('category_name')
        ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display all products.
     */
    public function products(Request $request)
    {
        $query = Product::with(['category', 'trader', 'inventory', 'dispatchState'])
            ->where('approval_status', 1) // Only approved products
            ->where('is_active', 1); // Only active products
            // Note: expires_at column removed - products don't expire

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by state
        if ($request->filled('state_id')) {
            $query->where('dispatch_state_id', $request->state_id);
        }

        // Filter by format type
        if ($request->filled('format_type')) {
            $query->where('format_type', $request->format_type);
        }

        // Filter by price range
        if ($request->filled('price_range')) {
            $priceRange = $request->price_range;
            if ($priceRange === '0-100') {
                $query->whereBetween('base_price', [0, 100]);
            } elseif ($priceRange === '100-500') {
                $query->whereBetween('base_price', [100, 500]);
            } elseif ($priceRange === '500-1000') {
                $query->whereBetween('base_price', [500, 1000]);
            } elseif ($priceRange === '1000+') {
                $query->where('base_price', '>=', 1000);
            }
        }

        // Search by product name or description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('product_name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('hsn_code', 'like', "%{$searchTerm}%");
            });
        }

        // Get paginated products
        $products = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get all categories for filter dropdown
        $categories = Category::where('active', true)
            ->whereNull('deleted_at')
            ->orderBy('category_name')
            ->get();

        // Get all states for filter dropdown
        $states = State::orderBy('state_name')->get();

        return view('products.index', compact('products', 'categories', 'states'));
    }

    /**
     * Display specific category products.
     */
    public function categoryProducts($categorySlug)
    {
        $category = Category::where('category_slug', $categorySlug)
            ->where('active', true)
            ->with(['subCategories' => function($query) {
                $query->where('active', true)
                      ->whereNull('deleted_at')
                      ->orderBy('order');
            }])
            ->firstOrFail();

        return view('categories.show', compact('category'));
    }

    /**
     * Display terms and conditions.
     */
    public function termsAndConditions()
    {
        return view('pages.terms-and-conditions');
    }

    /**
     * Display privacy policy.
     */
    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    /**
     * Display disclaimer.
     */
    public function disclaimer()
    {
        return view('pages.disclaimer');
    }

    /**
     * Display today's transaction security page.
     */
    public function todayTransSecure()
    {
        return view('pages.today-trans-secure');
    }

    /**
     * Display terms of use for buyers and sellers.
     */
    public function termsOfUseBuyerSeller()
    {
        return view('pages.terms-of-use-buyer-seller');
    }

    /**
     * Display liability of services page.
     */
    public function liabilityOfServices()
    {
        return view('pages.liability-of-services');
    }

    /**
     * Display FAQ page.
     */
    public function faq()
    {
        // For now, return static FAQs. Later this would come from database
        $faqs = [
            [
                'question' => 'How do I register as a trader on FarmTradeX?',
                'answer' => 'To register as a trader, click on the "Register" button and choose your account type (Buyer, Supplier, or Registered Trader). Fill in the required information including your business details, upload necessary documents, and submit for verification.'
            ],
            [
                'question' => 'What documents are required for registration?',
                'answer' => 'For basic registration, you need a profile picture and contact details. For suppliers and traders, additional documents like PAN card, GST certificate (for registered traders), and business registration documents are required.'
            ],
            [
                'question' => 'How does the verification process work?',
                'answer' => 'After submitting your registration, our team reviews your documents and information. The verification process typically takes 2-3 business days. You will receive an email notification once your account is verified.'
            ],
            [
                'question' => 'What are the payment methods available?',
                'answer' => 'We support multiple payment methods including bank transfers, UPI, digital wallets, and online banking. All payments are secured and processed through encrypted channels.'
            ],
            [
                'question' => 'How can I track my orders?',
                'answer' => 'Once logged in, you can track all your orders from your dashboard. You will receive real-time updates via email and SMS about order status, dispatch, and delivery.'
            ],
            [
                'question' => 'What is the minimum order quantity?',
                'answer' => 'Minimum order quantities vary by product and supplier. Each product listing shows the minimum order requirement. You can contact the supplier directly for bulk order negotiations.'
            ],
            [
                'question' => 'How do I become a verified supplier?',
                'answer' => 'To become a verified supplier, register with complete business documentation, maintain good transaction ratings, and comply with quality standards. Our team will review and grant verified status based on performance.'
            ],
            [
                'question' => 'What support is available for trading queries?',
                'answer' => 'We provide 24/7 customer support through phone, email, and chat. Our trading experts can assist you with product queries, order management, and technical support.'
            ]
        ];

        return view('pages.faq', compact('faqs'));
    }

    /**
     * Display career opportunities.
     */
    public function career()
    {
        return view('pages.career');
    }

    /**
     * Display import/export services page.
     */
    public function importExport()
    {
        return view('pages.import-export');
    }

    /**
     * Handle import/export inquiry form.
     */
    public function postImportExport(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'company' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Save inquiry and send notification
        return redirect()->back()->with('success', 'Your import/export inquiry has been submitted successfully. Our team will contact you soon.');
    }

    /**
     * Show the National Distributorship page.
     */
    public function nationalDistributorship()
    {
        return view('pages.national-distributorship');
    }

    /**
     * Handle national distributorship inquiry.
     */
    public function postNationalDistributorship(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'business_type' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        return redirect()->back()->with('success', 'Your distributorship inquiry has been submitted successfully. Our team will review and contact you soon.');
    }

    /**
     * Search products.
     */
    public function searchProducts(Request $request)
    {
        $searchTerm = $request->get('q', '');
        // Redirect to main products page which handles search
        return redirect()->route('products.index', ['search' => $searchTerm]);
    }

    /**
     * Display product details.
     */
    public function productDetails($id, $slug = null)
    {
        $product = Product::with([
            'category',
            'subCategory',
            'trader',
            'inventory',
            'dispatchState'
        ])
        ->where('approval_status', 1) // Only approved products
        ->where('is_active', 1) // Only active products
        ->findOrFail($id);

        // Get similar products (same category, exclude current product)
        $similarProducts = Product::with(['category', 'trader'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('approval_status', 1)
            ->where('is_active', 1)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'similarProducts'));
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        // Save subscription to database
        return response()->json(['success' => true, 'message' => 'Successfully subscribed to newsletter!']);
    }

    /**
     * Display sitemap.
     */
    public function sitemap()
    {
        return view('pages.sitemap');
    }

    /**
     * Display help center.
     */
    public function helpCenter()
    {
        return view('pages.help-center');
    }
}