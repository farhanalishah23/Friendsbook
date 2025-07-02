<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Home Page
        $homePage = SiteSetting::where('key', 'home_page')->first();
        $homeData = [
            'section1_slider1_pre_title' => 'Instant money transfer',
            'section1_slider1_title' => 'Transfer Money Across World In Real Time',
            'section1_slider1_description' => 'Dea of denouncing pleasure and praising pain was born and lete system, and expound the an teachinas aiteme to ced aulia non nimaliam amet cit dolor',
            'section1_slider2_pre_title' => 'Online Payment System',
            'section1_slider2_title' => 'Secured & Easy Online Payment Solution',
            'section1_slider2_description' => 'Dea of denouncing pleasure and praising pain was born and lete system, and expound the ac teachings aitems to sed quia non numquam amet sit dolor.',
            'section1_slider3_pre_title' => 'Global Money Transfer',
            'section1_slider3_title' => 'Move Your Money In Easy Secured Steps',
            'section1_slider3_description' => 'Dea of denouncing pleasure and praising pain was born and lete system, and expound the ac teachings aitems to sed quia non numquam amet sit dolor.',


            'section2_exchange_rate' => '82.50',
            'section2_transition_fees' => '5.50',


            'section3_card_title1' => 'Create An Account',
            'section3_card_description1' => 'Lorem ipsum dolor sit amet dolor alut const slice elit aliquid dolor ametin perfer endis velit sed fuga volup tation sit praising pain.',
            'section3_card_title2' => 'Attach bank Account',
            'section3_card_description2' => 'Lorem ipsum dolor sit amet dolor alut const slice elit aliquid dolor ametin perfer endis velit sed fuga volup tation sit praising pain.',
            'section3_card_title3' => 'Send Money',
            'section3_card_description3' => 'Lorem ipsum dolor sit amet dolor alut const slice elit aliquid dolor ametin perfer endis velit sed fuga volup tation sit praising pain.',


            'section4_pre_title' => 'Why Choose Us',
            'section4_title' => 'Get World Class & Fastest Online Payment Service',
            'section4_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section4_feature_title1' => 'Low Costing',
            'section4_feature_description1' => 'Vestibulum ac diam sit amet quam vehicula elemen tum sed sit amet dui praesent sapien pelle tesque.',
            'section4_feature_title2' => 'Safe & Secure',
            'section4_feature_description2' => 'Vestibulum ac diam sit amet quam vehicula elemen tum sed sit amet dui praesent sapien pelle tesque.',
            'section4_feature_title3' => 'Live Support',
            'section4_feature_description3' => 'Vestibulum ac diam sit amet quam vehicula elemen tum sed sit amet dui praesent sapien pelle tesque.',


            'section5_happy_customers' => '5430',
            'section5_years_banking' => '25',
            'section5_our_branches' => '2597',
            'section5_projects' => '40467',


            'section6_pre_title' => 'Our Services',
            'section6_title' => 'Get Your Raxa online Banking',
            'section6_card_title1' => 'Mobile Banking',
            'section6_card_description1' => "Is simply dummy text of the printing and setting type the industry's standard dummy text ever since then nowpri nter took a galley alto.",
            'section6_card_title2' => 'Saving Account',
            'section6_card_description2' => "Is simply dummy text of the printing and setting type the industry's standard dummy text ever since then nowpri nter took a galley alto.",
            'section6_card_title3' => 'Secure Payment',
            'section6_card_description3' => "Is simply dummy text of the printing and setting type the industry's standard dummy text ever since then nowpri nter took a galley alto.",
            'section6_card_title4' => 'Personal Savings',
            'section6_card_description4' => "Is simply dummy text of the printing and setting type the industry's standard dummy text ever since then nowpri nter took a galley alto.",


            'section7_pre_title' => 'Online Shopping',
            'section7_title' => 'Shop Online Make In Online Banking Payments',
            'section7_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section7_line1' => 'Cards that work all across the world.',
            'section7_line2' => 'Highest Returns on your investments.',
            'section7_line3' => 'No ATM fees. No minimum balance. No overdrafts.',


            'section8_pre_title' => 'Goal Setting',
            'section8_title' => 'Manage Your Money With Online Banking Solution',
            'section8_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section8_line1' => 'Learn To Budget',
            'section8_line2' => 'Get Out Of Debt',
            'section8_line3' => 'Create An Emergency Fund',
            'section8_line4' => 'Save And Invest Your Money',
        ];

        $homePage->update([
            'value' => json_encode($homeData),
        ]);


        // About US
        $aboutUs = SiteSetting::where('key', 'about_us_page')->first();
        $aboutData = [
            'section1_pre_title' => 'Smart Banking',
            'section1_title' => 'The Better Way To Save & Invest Online Banking',
            'section1_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section1_line1' => 'Cards that work all across the world.',
            'section1_line2' => 'Highest Returns on your investments.',
            'section1_line3' => 'No ATM fees. No minimum balance. No overdrafts.',

            'section2_pre_title' => 'Our Services',
            'section2_title' => 'Providing Services For Last 25 Years With Reputation',
            'section2_card_title1' => 'Deadline Reminders',
            'section2_card_description1' => "Lorem ipsum dolor sit ametus situlo consec tetur adicingus elittque coris sapite illo sit.",
            'section2_card_title2' => 'Drag Functionality',
            'section2_card_description2' => "Lorem ipsum dolor sit ametus situlo consec tetur adicingus elittque coris sapite illo sit.",
            'section2_card_title3' => 'Simple Dashboard',
            'section2_card_description3' => "Lorem ipsum dolor sit ametus situlo consec tetur adicingus elittque coris sapite illo sit.",
            'section2_card_title4' => 'Email Notification',
            'section2_card_description4' => "Lorem ipsum dolor sit ametus situlo consec tetur adicingus elittque coris sapite illo sit.",


            'section3_pre_title' => 'Online Shopping',
            'section3_title' => 'Shop Online Make In Online Banking Payments',
            'section3_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section3_line1' => 'Cards that work all across the world.',
            'section3_line2' => 'Highest Returns on your investments.',
            'section3_line3' => 'No ATM fees. No minimum balance. No overdrafts.',


            'section4_pre_title' => 'Goal Setting',
            'section4_title' => 'Manage Your Money With Online Banking Solution',
            'section4_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section4_line1' => 'Learn To Budget',
            'section4_line2' => 'Get Out Of Debt',
            'section4_line3' => 'Create An Emergency Fund',
            'section4_line4' => 'Save And Invest Your Money',


            'section5_pre_title' => 'Banking Security',
            'section5_title' => 'The Safest Way To Transact Your Money Fast',
            'section5_description' => "There are many variations of passages of Lorem Ipsum amet avoilble but majority have suffered alteration in some form, by injected humur or randomise words which don't sure amet sit dolor quras alto lorem.",
            'section5_feature_title1' => 'Pay Online Securely',
            'section5_feature_description1' => "Vestibulum ac diam sit amet quam vehicula elemen tum sed sit amet dui praesent sapien pellen tesque.",
            'section5_feature_title2' => 'Convert Your Money In Seconds',
            'section5_feature_description2' => "Vestibulum ac diam sit amet quam vehicula elemen tum sed sit amet dui praesent sapien pellen tesque.",
        ];

        $aboutUs->update([
            'value' => json_encode($aboutData),
        ]);


        // FAQ's
        $faqs = [
            [
                'question' => "What Is Bank Account?",
                'answer' => "It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, making it look like readable English.",
            ],
            [
                'question' => "How Do I Activate My Card?",
                'answer' => "It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, making it look like readable English.",
            ],
            [
                'question' => "How Do I Change My Password?",
                'answer' => "It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, making it look like readable English.",
            ],
            [
                'question' => "How To Successfully Change My Account Name?",
                'answer' => "It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, making it look like readable English.",
            ],
            [
                'question' => "What Are The Requirements For A Business Loan?",
                'answer' => "It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, making it look like readable English.",
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }



        // Terms of Service
        $termsContent = '<div class="single-terms"> <h3>Legal Disclaimer: </h3> <p>We may collect personal identification information from Users in a variety of ways, including, but not limited to, when Users visit our site, subscribe to the newsletter, fill out a form, and in connection with other <strong>activities</strong>, services, features or resources we make available on our Site. Users may be asked for, as appropriate, name, email address, mailing address, phone number, <a href="index.html">company name</a>. We will collect personal identification information from Users only if they voluntarily consent such information to us. Users can always refuse to supply personally identification information, except that it may prevent them from engaging in certain Site related activities.</p> </div> <div class="single-terms"> <h3>Credit Reporting Terms of Service</h3> <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Harum, quod. Ratione ex delectus quis tenetur odio non alias numquam official ipsum dolor sit, amet consectetur adipisicing elit. Accusamus, laborum.</p> <ol> <li>Mauris ut in vestibulum hasellus ultrices fusce nibh justo, venenatis, amet. Lectus quam in lobortis.</li> <li>Consectetur phasellus <strong>ultrices</strong> fusce nibh justo, venenatis, amet. Lectus quam in lobortis justo venenatis amet.</li> <li>Lectus quam there are two thing is very important in Consectetur phasellus ultrices fusce nibh justo, venenatis, amet in lobortis.</li> <li>Web Development very creative to do something , mauris ut in vestibulum. Consectetur phasellus ultrices fusce nibh justo, venenatis, amet to all design.</li> </ol> </div> <div class="single-terms"> <h3>Ownership of Site Agreement to Terms of Use</h3> <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, facilis saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga.</p> <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos doloribus ea pariatur corrupti rerum deserunt, ipsum, ipsa eos veniam aspernatur fuga, optio soluta? Libero neque reiciendis cupiditate dolores nam. Earum eius similique sapiente. Iure, sit non. At fuga ipsam veniam.</p> </div> <div class="single-terms"> <h3>Provision of Services</h3> <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos doloribus ea pariatur corrupti rerum deserunt, ipsum, ipsa eos veniam aspernatur fuga, optio soluta? Libero neque reiciendis cupiditate dolores nam. Earum eius similique sapiente. Iure, sit non. At fuga ipsam veniam.</p> <ul class="content-feature-list  list-style mb-3"> <li><i class="ri-checkbox-multiple-line"></i>Lorem ipsum dolor, sit amet.</li> <li><i class="ri-checkbox-multiple-line"></i>Amet consectetur adipisicing elit. Officia, odit!</li> <li><i class="ri-checkbox-multiple-line"></i>Aquaerat ipsa quis possimus.</li> <li><i class="ri-checkbox-multiple-line"></i>Lorem, ipsum dolor sit amet consectetur adipi.</li> <li><i class="ri-checkbox-multiple-line"></i>Consectetur adipisicing elit. Voluptatibus, dignissimos.</li> <li><i class="ri-checkbox-multiple-line"></i>Highly professional administration. </li> </ul> </div> <div class="single-terms"> <h3> Limitation of Liability</h3> <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, facilis saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga.</p> </div> <div class="single-terms"> <h3> Accounts, Passwords and Security</h3> <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, facilis saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga.</p> <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos doloribus ea pariatur corrupti ullam autem magni quod sint tempore saepe ullam autem magni.</p> </div>';

        $terms = SiteSetting::firstOrCreate(['key' => 'terms']);
        $terms->update([
            'value' => $termsContent,
        ]);


        // Privacy Policy
        $privacyContent = '<div class="single-terms"> <h3>Information Collection</h3> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, <a href="index.html">company name</a> saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga. </p> <p> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos <strong>activities</strong> ea pariatur corrupti rerum deserunt, ipsum, ipsa eos veniam aspernatur fuga, optio soluta? Libero neque reiciendis cupiditate dolores nam. Earum eius similique sapiente. Iure, sit non. At fuga ipsam veniam. </p> </div> <div class="single-terms"> <h3>How We Use Cookies</h3> <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos doloribus ea pariatur corrupti rerum deserunt, ipsum, ipsa eos veniam aspernatur fuga, optio soluta? Libero neque reiciendis cupiditate dolores nam. Earum eius similique sapiente. Iure, sit non. At fuga ipsam veniam.</p> <ul class="content-feature-list list-style mb-3"> <li><i class="ri-checkbox-multiple-line"></i>Lorem ipsum dolor, sit amet.</li> <li><i class="ri-checkbox-multiple-line"></i>Amet consectetur adipisicing elit. Officia, odit!</li> <li><i class="ri-checkbox-multiple-line"></i>Aquaerat ipsa quis possimus.</li> <li><i class="ri-checkbox-multiple-line"></i>Lorem, ipsum dolor sit amet consectetur adipi.</li> <li><i class="ri-checkbox-multiple-line"></i>Consectetur adipisicing elit. Voluptatibus, dignissimos.</li> <li><i class="ri-checkbox-multiple-line"></i>Highly professional administration. </li> </ul> </div> <div class="single-terms"> <h3>The Collection, Process, and Use of Personal Data</h3> <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, facilis saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga.</p> </div> <div class="single-terms"> <h3>Data Protection</h3> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, company name saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga. </p> <p> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nihil eveniet quas dignissimos <strong>aspernatur</strong> ea pariatur corrupti rerum deserunt, ipsum, ipsa eos veniam aspernatur fuga, optio soluta? Libero neque reiciendis cupiditate dolores nam. Earum eius similique sapiente. Iure, sit non. At fuga ipsam veniam. </p> </div> <div class="single-terms"> <h3>The Collection, Process and Use of Personal Data</h3> <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Harum, quod. Ratione ex delectus quis tenetur odio non alias numquam official ipsum dolor sit, amet consectetur adipisicing elit. Accusamus, laborum.</p> <ol> <li>Mauris ut in vestibulum hasellus ultrices fusce nibh justo, venenatis, amet. Lectus quam in lobortis.</li> <li>Consectetur phasellus <strong>ultrices</strong> fusce nibh justo, venenatis, amet. Lectus quam in lobortis justo venenatis amet.</li> <li>Lectus quam there are two thing is very important in Consectetur phasellus ultrices fusce nibh justo, venenatis, amet in lobortis.</li> <li>Web Development very creative to do something , mauris ut in vestibulum.</li> </ol> </div> <div class="single-terms"> <h3>Our Policy For Age Under 18</h3> <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime nulla minus quasi. Voluptatem, facilis saepe ullam autem magni quod sint tempore, eius molestias aliquam debitis. Neque saepe dignissimos repudiandae fuga.</p> </div> ';

        $privacy = SiteSetting::firstOrCreate(['key' => 'privacy']);
        $privacy->update([
            'value' => $privacyContent,
        ]);
    }
}
