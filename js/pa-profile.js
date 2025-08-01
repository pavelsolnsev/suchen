jQuery(document).ready(function ($) {
    // Переключить страницу в режим редактирования
    const profileForm = $('#profile-form')
    const formModeBtn = $('.js-form-reg-mode')

    if (formModeBtn && profileForm) {
        formModeBtn.on('click', function (event) {
            event.preventDefault()
            profileForm.toggleClass('edit')
        })
    }

    // Инициализация текстового редактора
    const CKToolBar = [
        'heading', '|',
        'bold', 'italic', '|',
        'numberedList', '|',
        'undo', 'redo'
    ]

    const descriptionTextarea = document.querySelector('#Description')
    if (descriptionTextarea) {
        ClassicEditor
            .create(descriptionTextarea, {
                toolbar: CKToolBar
            })
            .catch(error => {
                console.log('error: ', error)
            })
    }

    const legalInfoTextarea = document.querySelector('#Legallinfo')
    if (descriptionTextarea) {
        ClassicEditor
            .create(legalInfoTextarea, {
                toolbar: CKToolBar
            })
            .catch(error => {
                console.log('error: ', error)
            })
    }

    // Управление аватаркой
    const avatarInput = document.getElementById('js-profile-logo-input');
    const avatarPreview = document.querySelector('.profile__logo-photo');
    const deleteAvatarBtn = document.getElementById('js-profile-logo-del');

    if (avatarInput && deleteAvatarBtn) {
        avatarInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const curAvatarImg = document.querySelector('.profile__logo-photo img');
                    if (curAvatarImg) {
                        curAvatarImg.remove();
                    }

                    const avatarImg = document.createElement('img');
                    avatarImg.src = `${e.target.result}`;
                    avatarPreview.appendChild(avatarImg);
                    deleteAvatarBtn.removeAttribute('disabled');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        deleteAvatarBtn.addEventListener('click', function () {
            avatarInput.value = null;
            const avatarImg = document.querySelector('.profile__logo-photo img');
            if (avatarImg) {
                avatarImg.remove();
            }
            deleteAvatarBtn.setAttribute('disabled', true);
        });
    }
})