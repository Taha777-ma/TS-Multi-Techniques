@props(['show' => false])

<section id="temoignage-form"
         x-data="{
            open: @js($show),
            init() {
                if (window.location.hash === '#temoignage-form') {
                    this.open = true;
                }
            },
            close() {
                this.open = false;
                if (window.location.hash === '#temoignage-form') {
                    history.replaceState(null, '', window.location.pathname + window.location.search);
                }
            },
            openForm() {
                this.open = true;
                this.$nextTick(() => this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' }));
            }
         }"
         x-init="init()"
         x-show="open"
         x-cloak
         @open-testimonial-form.window="openForm()"
         class="py-16 sm:py-20"
         style="background-color: #7A7F5D;">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6 lg:px-12 mb-6 sm:mb-8">
        <div class="flex items-start justify-end">
            <button type="button"
                    @click="close()"
                    class="flex items-center gap-4 text-white text-xl sm:text-2xl font-light font-dm transition-all duration-300 hover:opacity-70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#7A7F5D] rounded-sm"
                    aria-label="Fermer le formulaire">
                <span>Fermer</span>
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        <div class="text-center mb-10">
            <h2 class="font-syne text-3xl sm:text-4xl font-bold text-white mb-3">
                Partager votre témoignage
            </h2>
            <p class="text-white/60 text-sm">Votre avis sera publié après validation de notre équipe.</p>
        </div>

        @if(session('testimonial_success'))
            <div class="mb-8 px-6 py-4 rounded-2xl text-sm flex items-center gap-3 bg-white/20 text-white border border-white/30">
                <i class="fa-solid fa-circle-check text-lg"></i>
                {{ session('testimonial_success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('testimonials.store') }}"
              class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1.5">Prénom *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Entrez votre prénom"
                           class="w-full px-4 py-3.5 rounded-xl text-sm text-[#1E1E1C] outline-none"
                           style="background-color: #F5F1EB; border: 1px solid transparent;"
                           onfocus="this.style.borderColor='#1E1E1C'"
                           onblur="this.style.borderColor='transparent'">
                    @error('name') <p class="text-white/80 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1.5">Nom</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                           placeholder="Entrez votre nom"
                           class="w-full px-4 py-3.5 rounded-xl text-sm text-[#1E1E1C] outline-none"
                           style="background-color: #F5F1EB; border: 1px solid transparent;"
                           onfocus="this.style.borderColor='#1E1E1C'"
                           onblur="this.style.borderColor='transparent'">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80 mb-1.5">Adresse e-mail *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="Votre e-mail"
                       class="w-full px-4 py-3.5 rounded-xl text-sm text-[#1E1E1C] outline-none"
                       style="background-color: #F5F1EB; border: 1px solid transparent;"
                       onfocus="this.style.borderColor='#1E1E1C'"
                       onblur="this.style.borderColor='transparent'">
                @error('email') <p class="text-white/80 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80 mb-2">Note *</label>
                <div class="flex gap-2" id="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button"
                            onclick="setRating({{ $i }})"
                            class="star-btn text-3xl transition-all duration-200"
                            data-value="{{ $i }}"
                            style="color: rgba(255,255,255,0.3);">
                        ★
                    </button>
                    @endfor
                    <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', 5) }}" required>
                </div>
                @error('rating') <p class="text-white/80 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-white/80 mb-1.5">Votre témoignage *</label>
                <textarea name="content" rows="5" required
                          placeholder="Racontez-nous votre expérience..."
                          class="w-full px-4 py-3.5 rounded-xl text-sm text-[#1E1E1C] outline-none resize-none"
                          style="background-color: #F5F1EB; border: 1px solid transparent;"
                          onfocus="this.style.borderColor='#1E1E1C'"
                          onblur="this.style.borderColor='transparent'">{{ old('content') }}</textarea>
                @error('content') <p class="text-white/80 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="text-center pt-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full text-sm font-medium transition-colors"
                        style="background-color: #F5F1EB; color: #7A7F5D;"
                        onmouseover="this.style.backgroundColor='white'"
                        onmouseout="this.style.backgroundColor='#F5F1EB'">
                    <i class="fa-solid fa-paper-plane"></i>
                    Envoyer mon témoignage
                </button>
            </div>

        </form>
    </div>
</section>

<script>
    function setRating(value) {
        const input = document.getElementById('rating-input');
        if (!input) return;
        input.value = value;
        document.querySelectorAll('.star-btn').forEach(btn => {
            btn.style.color = parseInt(btn.dataset.value) <= value
                ? '#FFD700'
                : 'rgba(255,255,255,0.3)';
        });
    }
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('rating-input');
        if (input) {
            setRating(parseInt(input.value) || 5);
        }
    });
</script>
