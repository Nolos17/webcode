<!-- Contact Section -->
@php
    use App\Models\Setting;
    $contactSection = $sections->where('slug', 'contact')->first();
@endphp

@if($contactSection?->enabled)
<section id="{{ $contactSection->slug }}" class="contact-modern py-5 {{ $contactSection->background_image ? 'text-white' : '' }}"
    @if($contactSection->background_image)
        style="background-image: url('{{ asset('storage/private/'.$contactSection->background_image) }}'); background-size: cover; background-position: center;"
    @endif
>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase font-light">{{ $contactSection->title }}</h2>
            <p class="section-subheading text-muted">{{ $contactSection->description }}</p>
        </div>

        <div class="row g-5">
            {{-- Contactos directos --}}
            <div class="col-lg-3">
                <div class="p-4 rounded-4 glass-card text-center">
                    <h4 class="fw-semibold mb-4 text-uppercase">Contáctame directamente</h4>
                    @php
                        $contacts = [
                            'WhatsApp' => [
                                'url' => $settings->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $settings->phone) : '#',
                                'class' => 'whatsapp',
                                'icon' => 'fab fa-whatsapp',
                                'text' => 'Envíame un mensaje ahora',
                            ],
                            'Telegram' => [
                                'url' => $settings->telegram ? 'https://t.me/' . ltrim($settings->telegram, '@') : '#',
                                'class' => 'telegram',
                                'icon' => 'fab fa-telegram',
                                'text' => 'Chat directo en la app',
                            ],
                        ];

                    @endphp
                    <div class="d-flex flex-column gap-3">
                        @foreach($contacts as $label => $c)
                        <a href="{{ $c['url'] }}" target="_blank" class="contact-btn {{ $c['class'] }} shadow {{ $c['url'] == '#' ? 'disabled-link' : '' }}">
                            <div class="icon-wrapper"><i class="{{ $c['icon'] }}"></i></div>
                            <div class="contact-text">
                                <span class="fw-bold">{{ $label }}</span>
                                <small>{{ $c['text'] }}</small>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    <p class="mt-3 small text-muted">O llena el formulario y te contactaré pronto.</p>
                </div>
            </div>

            {{-- Formulario --}}
            <div class="col-lg-9">
                <form id="contactForm" class="p-4 rounded-4 shadow-lg bg-white form-modern">
                    @csrf
                    <div class="mb-4 text-center"><h4 class="fw-semibold">Formulario</h4></div>
                    <div class="row g-3">
                        <input name="name" type="text" class="form-control form-control-lg" placeholder="Tu nombre *" required>
                        <input name="email" type="email" class="form-control form-control-lg" placeholder="Tu correo *" required>
                        <input name="phone" type="tel" class="form-control form-control-lg" placeholder="Tu número">
                        <textarea name="message" class="form-control form-control-lg" rows="5" placeholder="Tu mensaje *" required></textarea>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-gradient btn-lg px-5">
                                <i class="bi bi-send"></i> Enviar mensaje
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Modal de confirmación moderno -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header p-3" style="background: linear-gradient(135deg,#0088cc,#2AABEE);">
        <h5 class="modal-title">¡Mensaje Enviado!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-4">
        <i class="bi bi-check-circle-fill text-primary display-3 mb-3"></i>
        <p id="successMessage" class="fs-5">Tu mensaje ha sido enviado correctamente.</p>
      </div>
      <div class="modal-footer border-0 justify-content-center">
          <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal" id="closeModalBtn">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- AJAX envío -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    const modalEl = document.getElementById('successModal');

    form.addEventListener('submit', async e => {
        e.preventDefault();
        const formData = new FormData(form);

        try {
            const res = await fetch('{{ route("contact.store") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            });
            const result = await res.json();

            if(result.success){
                document.getElementById('successMessage').innerText = result.message;
                new bootstrap.Modal(modalEl).show();
                form.reset();
            } else {
                alert(result.message || 'Ocurrió un error.');
            }
        } catch(err){
            console.error(err);
            alert('Error al enviar el mensaje.');
        }
    });

    document.getElementById('closeModalBtn').addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>

<!-- Estilos simplificados -->
<style>
.glass-card { background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); }
.contact-btn { display:flex; align-items:center; gap:10px; padding:12px; border-radius:12px; color:#fff; text-decoration:none; transition:.2s; }
.contact-btn.disabled-link { opacity:.5; pointer-events:none; }
.contact-btn .icon-wrapper { font-size:1.8rem; transition:.3s; }
.contact-btn:hover .icon-wrapper { transform: rotate(10deg) scale(1.1); }
.contact-btn.whatsapp { background: linear-gradient(135deg,#25D366,#128C7E); }
.contact-btn.telegram { background: linear-gradient(135deg,#0088cc,#2AABEE); }
.contact-btn:hover { transform: translateY(-3px); box-shadow:0 5px 12px rgba(0,0,0,0.2); }
.btn-gradient { background: linear-gradient(135deg,#0066ff,#00ccff); color:#fff; border:none; border-radius:10px; transition:.2s; }
.btn-gradient:hover { transform: scale(1.05); box-shadow:0 0 12px rgba(0,204,255,0.4); }
.form-modern input, .form-modern textarea { border:2px solid #e0e0e0; border-radius:10px; transition:.3s; }
.form-modern input:focus, .form-modern textarea:focus { border-color:#00aaff; box-shadow:0 0 6px rgba(0,170,255,0.2); }
</style>
@endif
