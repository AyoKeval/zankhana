<footer class="bg-gray-900 text-gray-400 py-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 text-center md:text-left grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
        <div>
            <h4 class="text-white font-bold mb-3 uppercase tracking-wide">About Zankhana</h4>
            <p>Zankhana International E-Journal (ISSN 2350-0271) aims to provide a platform for diversity of
                intellectual pursuit from all corners of the society for enrichment and enhancement of researchers.
            </p>
            <div class="mt-4">
                <img src="" alt="Zankhana Logo" class="h-10 opacity-70 hover:opacity-100 transition">
            </div>
        </div>
        <div>
            <h4 class="text-white font-bold mb-3 uppercase tracking-wide">Quick Links</h4>
            <ul class="space-y-2">
                <li><a href="{{ url('publication') }}" class="hover:text-white transition">Publication</a></li>
            </ul>
            <h4 class="text-white font-bold my-3 uppercase tracking-wide">Privacy</h4>
            <ul class="space-y-2">
                <li>
                    <a href="{{ url('privacy/publication-ethics') }}" class="hover:text-white transition">
                        Publication Ethics</a>
                </li>
                <li>
                    <a href="{{ url('privacy/plagiarism-policy') }}" class="hover:text-white transition">
                        Plagiarism Policy</a>
                </li>
                <li>
                    <a href="{{ url('privacy/copyright-policy') }}" class="hover:text-white transition">
                        Copyright Policy</a>
                </li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-bold mb-3 uppercase tracking-wide">Contact Us</h4>
            <p class="font-bold text-white mb-1">Madhav Publication</p>
            <p class="text-xs text-gray-400 mb-3">(Official Publisher of Zankhana International E-Journal)</p>
            <a href="mailto:zankhanaejournal@gmail.com">Email: zankhanaejournal@gmail.com</a>
            <p class="mt-2 text-xs italic">Location: "Manas", Panch Pada, Shivaji Nagar, Botad, State: Gujarat, India
            </p>
            <p class="mt-4 text-xs font-medium text-ugcOrange">Powered & Designed by AyoSoftech</p>
        </div>
    </div>
    <div
        class="text-center text-xs mt-8 pt-6 border-t border-gray-800 font-medium flex flex-col sm:flex-row items-center justify-center gap-2">
        <span>&copy; {{ date('Y') }} Zankhana International E-Journal. All Rights Reserved.</span>
        <span class="hidden sm:inline text-gray-600">•</span>
        <span class="text-gray-400">v{{ config('app.version') }}</span>
    </div>
</footer>
