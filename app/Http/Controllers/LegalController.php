<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public function dmca()
    {
        return view('legal.page', [
            'pageTitle' => 'DMCA & Copyright Policy',
            'pageDescription' => 'DMCA copyright takedown policy and contact information for HComicx.',
            'pageBody' => '
                <p><strong>HComicx</strong> (hcomix.cc) respects the intellectual property rights of others and complies with the Digital Millennium Copyright Act (17 U.S.C. &sect; 512).</p>
                <p>HComicx operates as an automated index and reader that aggregates publicly available links and metadata from third-party sources. If you believe any content accessible through our service infringes your copyright, please submit a written takedown notice containing:</p>
                <ul class="list-disc pl-6 space-y-2 text-zinc-300">
                    <li>Identification of the copyrighted work claimed to have been infringed.</li>
                    <li>Exact URL(s) on <code>https://hcomix.cc</code> where the material is located.</li>
                    <li>Your contact information (name, organization, and valid email address).</li>
                    <li>A statement of good-faith belief that the disputed use is not authorized by the copyright owner.</li>
                </ul>
                <p>Send DMCA notices to: <a href="mailto:dmca@hcomix.cc" class="text-rose-400 hover:text-rose-300 underline">dmca@hcomix.cc</a> (or <a href="mailto:francism4402@gmail.com" class="text-rose-400 hover:text-rose-300 underline">francism4402@gmail.com</a>). Valid requests are processed promptly within 24&ndash;48 hours.</p>
            ',
        ]);
    }

    public function privacy()
    {
        return view('legal.page', [
            'pageTitle' => 'Privacy Policy',
            'pageDescription' => 'Privacy Policy for HComicx (hcomix.cc).',
            'pageBody' => '
                <p><strong>HComicx</strong> (hcomix.cc) values your privacy. We do not require user registration or collect personal account profiles to browse or read.</p>
                <h2 class="text-lg font-bold text-white pt-2">Cookies &amp; Third-Party Advertising</h2>
                <p>We use essential session cookies for site functionality and partner with third-party adult advertising networks (such as ExoClick and TrafficStars) that may use cookies, local storage, or anonymous identifiers to serve relevant ads and enforce frequency capping.</p>
                <h2 class="text-lg font-bold text-white pt-2">Server Logs</h2>
                <p>Standard web server and CDN logs (IP address, user-agent, requested URL) are processed temporarily for security, DDoS mitigation, and performance monitoring.</p>
                <p>For privacy inquiries, contact <a href="mailto:francism4402@gmail.com" class="text-rose-400 hover:text-rose-300 underline">francism4402@gmail.com</a>.</p>
            ',
        ]);
    }

    public function terms()
    {
        return view('legal.page', [
            'pageTitle' => 'Terms of Service',
            'pageDescription' => 'Terms of Service and 18+ age requirement for HComicx.',
            'pageBody' => '
                <p>By accessing <strong>HComicx</strong> (hcomix.cc), you confirm that you are at least <strong>18 years of age</strong> (or the age of majority in your jurisdiction) and consent to viewing adult-oriented illustrated comics, manga, and manhwa.</p>
                <p>All fictional characters depicted in adult content are intended to represent consenting adults. HComicx strictly prohibits any content depicting minors, non-consensual violence, or illegal material.</p>
                <p>If you are under 18 or offended by adult material, you must leave this website immediately.</p>
            ',
        ]);
    }

    public function compliance2257()
    {
        return view('legal.page', [
            'pageTitle' => '18 U.S.C. 2257 Exemption Notice',
            'pageDescription' => '18 U.S.C. 2257 compliance and exemption notice for HComicx.',
            'pageBody' => '
                <p><strong>HComicx</strong> (hcomix.cc) is not a producer of any visual depictions of actual sexually explicit conduct. All comics, manga, manhwa, and illustrations indexed on this site are fictional works or third-party links.</p>
                <p>To the extent any third-party material is referenced, HComicx is exempt from 18 U.S.C. &sect; 2257 record-keeping requirements as a secondary/indexing service provider.</p>
            ',
        ]);
    }
}
