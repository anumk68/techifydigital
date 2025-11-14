<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\Setting;
use App\Models\Subscribe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\SettingsPag;

use function Ramsey\Uuid\v1;

class IndexController extends Controller
{
    protected $title_default;
    protected $description_default;
    protected $keyword_default;

    public function __construct()
    {
        $this->title_default = 'Top Digital Marketing & Web Development Agency USA | Techify Digital';
        $this->description_default  = 'We offer top digital marketing and web development services in the USA, including SEO, PPC, social media marketing, and custom web solutions. Contact us today!';
        $this->keyword_default   = '';
    }

    //
    public function index()
    {
        $data  = SettingsPag::where('page','home')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.index', compact('title','desc','key','faq','extra'));
    }

    public function not_found()
    {
        return view('frontend.404');
    }

    public function about()
    {
        $data  = SettingsPag::where('page','about-us')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.about', compact('title','desc','key','faq','extra'));
    }
    public function blog_detail()
    {
        $data  = SettingsPag::where('page','blog')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.blog_detail', compact('title','desc','key','faq','extra'));
    }
    public function blog()
    {
        $data  = SettingsPag::where('page','blog')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.blogs', compact('title','desc','key','faq','extra'));
    }
    public function contact()
    {
        $data  = SettingsPag::where('page','contact')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.contact', compact('title','desc','key','faq','extra'));
    }
    public function content_marketing_agency()
    {
        $data  = SettingsPag::where('page','content-marketing-services')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.content_marketing_agency', compact('title','desc','key','faq','extra'));
    }
    public function e_commerce_seo()
    {
        $data  = SettingsPag::where('page','e-commerce-seo')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.ecommerce_seo', compact('title','desc','key','faq','extra'));
    }
    public function local_seo()
    {
        $data  = SettingsPag::where('page','local-seo')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.local_seo', compact('title','desc','key','faq','extra'));
    }
    public function ppc_services()
    {
        $data  = SettingsPag::where('page','ppc-services')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.ppc_service', compact('title','desc','key','faq','extra'));
    }
    public function privacy_policy()
    {
        $data  = SettingsPag::where('page','privacy-policy')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.privacy_policy', compact('title','desc','key','faq','extra'));
    }
    public function refund_policy()
    {
        $data  = SettingsPag::where('page','refund-policy')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.refund' , compact('title','desc','key','faq','extra'));
    }
    public function seo_services()
    {
        $data  = SettingsPag::where('page','seo-services')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.seo_service' , compact('title','desc','key','faq','extra'));
    }
    public function social_media_marketing()
    {
        $data  = SettingsPag::where('page','social-media-marketing')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.social_media_marketing' , compact('title','desc','key','faq','extra'));
    }
    public function termsAndCondition()
    {
        $data  = SettingsPag::where('page','termsAndCondition')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.term' , compact('title','desc','key','faq','extra'));
    }
    public function web_design()
    {
        $data  = SettingsPag::where('page','web-design')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.web_design' , compact('title','desc','key','faq','extra'));
    }
    public function web_development()
    {
        $data  = SettingsPag::where('page','web-development')->first();
        $title = $data->title ?? $this->title_default;
        $desc  = $data->description ?? $this->description_default;
        $key   = $data->keyword ?? $this->keyword_default;
        $faq   = $data->faq_schema ?? '';
        $extra = $data->extra_schema ?? '';
        return view('frontend.web_development', compact('title','desc','key','faq','extra'));
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $otp = rand(100000, 999999);
        Session::put('contact_otp', $otp);
        Session::put('contact_email', $request->email);
        Mail::raw("Your verification OTP is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Email Verification OTP');
        });
        return response()->json(['success' => true, 'message' => 'OTP sent successfully!']);
    }
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);
        if (
            Session::get('contact_otp') == $request->otp &&
            Session::get('contact_email') == $request->email
        ) {
            Session::put('contact_verified', true);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Invalid OTP']);
    }
    public function submit(Request $request)
    {
        if (!Session::get('contact_verified')) {
            return response()->json(['success' => false, 'message' => 'Please verify your email first.']);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'service' => 'required',
        ]);
        Contact::create($validated);
        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactMail($validated));
        Session::forget(['contact_verified', 'contact_otp', 'contact_email']);
        return response()->json(['success' => true]);
    }
    // public function submit(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'phone' => 'required',
    //         'service' => 'required',
    //     ]);
    //     Contact::create($validated);
    //     Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactMail($validated));
    //     return response()->json(['success' => true]);
    // }
    public function subscribe(Request $request)
    {
        try {
            // Validate the email
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|unique:subscribes,email',
            ], [
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email is already subscribed.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first('email'),
                ], 422);
            }

            $subscription = Subscribe::create([
                'email' => $request->email,
            ]);

            Mail::raw("New subscription: " . $request->email, function ($message) {
                $message->to(env('MAIL_FROM_ADDRESS'))
                    ->subject('New Subscription');
            });

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing!',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Subscription error: ' . $e->getMessage());

            // Check if it's a duplicate entry error
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return response()->json([
                    'success' => false,
                    'message' => 'This email is already subscribed.',
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again later.',
            ], 500);
        }
    }
}
