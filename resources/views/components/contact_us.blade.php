<!-- Contact Us Section -->
<section id="contact" class="py-20" style="background-color:#001A1F;">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

            <!-- Left: Copy + Form -->
            <div>
                <p class="text-sm font-medium tracking-wide text-teal-200/80">Contact Us</p>
                <h2 class="mt-3 text-3xl md:text-5xl font-semibold leading-tight text-white">
                    Want sparkling clean floors without the hassle? Let’s make it easy.
                </h2>
                <p class="mt-4 text-base md:text-lg text-white/80 max-w-2xl">
                    Fill in your info below for a fast, simple, stress-free or call 214-644-6684 to get a free quote.
                </p>

                <form action="#" method="post" class="mt-8 space-y-5 max-w-2xl">
                    <!-- Name -->
                    <div>
                        <label for="contact_name" class="block text-sm font-medium text-white/80">Name</label>
                        <input
                            id="contact_name" name="name" type="text" autocomplete="name" required
                            class="mt-2 block w-full rounded-md bg-transparent border border-white/20 px-4 py-3 text-white placeholder-white/40
                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Your full name" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-white/80">Email</label>
                        <input
                            id="contact_email" name="email" type="email" autocomplete="email" required
                            class="mt-2 block w-full rounded-md bg-transparent border border-white/20 px-4 py-3 text-white placeholder-white/40
                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="you@example.com" />
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-white/80">Phone</label>
                        <input
                            id="contact_phone" name="phone" type="tel" autocomplete="tel"
                            class="mt-2 block w-full rounded-md bg-transparent border border-white/20 px-4 py-3 text-white placeholder-white/40
                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="(555) 555-5555" />
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="contact_message" class="block text-sm font-medium text-white/80">Message</label>
                        <textarea
                            id="contact_message" name="message" rows="6"
                            class="mt-2 block w-full rounded-md bg-transparent border border-white/20 px-4 py-3 text-white placeholder-white/40
                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-y"
                            placeholder="Type your message..."></textarea>
                    </div>

                    <!-- Submit -->
                    <div>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white
                     shadow-sm ring-1 ring-inset ring-white/10 transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-[#001A1F] focus:ring-blue-500">
                            Get a Free Estimate
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Image -->
            <div class="relative">
                <div class="rounded-xl overflow-hidden shadow-2xl ring-1 ring-white/10">
                    <img
                        src="/images/contact_us.jpg"
                        alt="Beautiful refinished wood floors in a living room"
                        class="w-full object-cover" />
                </div>
            </div>

        </div>
    </div>
</section>
