<x-layout.app title="Marathon Web - Contact">
    <div class="contact-page">
        
        <!-- Description intro -->
        <div class="contact-intro">
            <p class="contact-intro__text">
                Ce site est dédié à la découverte, à l'analyse et à la culture de la bossa nova. Une question, une suggestion ou une envie de collaboration ? <br> N'hésitez pas à nous écrire.
            </p>
        </div>

        <!-- Section avec image et contact info -->
        <div class="contact-section">
            <div class="contact-image">
                <img src="{{Vite::asset('resources/images/rio.jpg')}}" alt="Bossa Nova">
            </div>

            <div class="contact-info">
                <h2 class="contact-info__title">Moyens de contact</h2>
                
                <div class="contact-info__item">
                    <h3>Adresse e-mail principale</h3>
                    <p><a href="mailto:contact@marathon-web.fr">contact@marathon-web.fr</a></p>
                </div>

                <div class="contact-info__item">
                    <h3>E-mail éditorial</h3>
                    <p><a href="mailto:redaction@marathon-web.fr">redaction@marathon-web.fr</a></p>
                </div>

                <div class="contact-info__item">
                    <h3>E-mail partenariats</h3>
                    <p><a href="mailto:partenariats@marathon-web.fr">partenariats@marathon-web.fr</a></p>
                </div>
            </div>
        </div>

        <!-- Formulaire de contact -->
        <div class="contact-form-wrapper">
            <form  class="contact-form">
                @csrf

                <div class="contact-form__row">
                    <div class="contact-form__group">
                        <input type="text" name="nom" placeholder="Nom" class="contact-form__input" required>
                    </div>
                    <div class="contact-form__group">
                        <input type="text" name="prenom" placeholder="Prénom" class="contact-form__input" required>
                    </div>
                </div>

                <div class="contact-form__group">
                    <input type="email" name="email" placeholder="Adresse mail" class="contact-form__input" required>
                </div>

                <div class="contact-form__group">
                    <textarea name="message" placeholder="Message" class="contact-form__textarea" required></textarea>
                </div>

                <button type="submit" class="contact-form__button">Envoyer</button>
            </form>
        </div>

    </div>
</x-layout.app>
