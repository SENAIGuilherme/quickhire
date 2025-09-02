    // Máscara para CNPJ
    if (document.getElementById('cnpj')) {
        const cnpjInput = document.getElementById('cnpj');
        cnpjInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) value = value.substring(0, 2) + '.' + value.substring(2);
            if (value.length > 6) value = value.substring(0, 6) + '.' + value.substring(6);
            if (value.length > 10) value = value.substring(0, 10) + '/' + value.substring(10);
            if (value.length > 15) value = value.substring(0, 15) + '-' + value.substring(15);
            e.target.value = value.substring(0, 18);
        });
    }
document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.getElementById('registerForm');
    const fullNameInput = document.getElementById('name');
    const cpfInput = document.getElementById('cpf');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const birthDateInput = document.getElementById('birthDate');
    const genderInput = document.getElementById('gender');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    const cepInput = document.getElementById('cep');
    const stateInput = document.getElementById('state');
    const cityInput = document.getElementById('city');
    const streetInput = document.getElementById('street');
    const numberInput = document.getElementById('number');
    const termsInput = document.getElementById('terms');
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');
    const successModal = document.getElementById('successModal');
    const modalContent = document.getElementById('modalContent');
    const closeModal = document.getElementById('closeModal');
    const progressBar = document.getElementById('progressBar');

    // Elementos de força da senha
    const strength1 = document.getElementById('strength1');
    const strength2 = document.getElementById('strength2');
    const strength3 = document.getElementById('strength3');
    const strength4 = document.getElementById('strength4');

    // Elementos de erro
    const errorElements = {
        fullName: document.getElementById('fullNameError'),
        cpf: document.getElementById('cpfError'),
        email: document.getElementById('emailError'),
        phone: document.getElementById('phoneError'),
        birthDate: document.getElementById('birthDateError'),
        gender: document.getElementById('genderError'),
        password: document.getElementById('passwordError'),
        confirmPassword: document.getElementById('confirmPasswordError'),
        cep: document.getElementById('cepError'),
        state: document.getElementById('stateError'),
        city: document.getElementById('cityError'),
        street: document.getElementById('streetError'),
        number: document.getElementById('numberError'),
        terms: document.getElementById('termsError')
    };

    // Alternar visibilidade da senha
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Alternar visibilidade da confirmação de senha
    if (toggleConfirmPassword && confirmPasswordInput) {
        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Máscara para CPF
    if (cpfInput) {
        cpfInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 3) value = value.substring(0, 3) + '.' + value.substring(3);
            if (value.length > 7) value = value.substring(0, 7) + '.' + value.substring(7);
            if (value.length > 11) value = value.substring(0, 11) + '-' + value.substring(11);
            e.target.value = value.substring(0, 14);

            // Validação simples de CPF
            if (value.length === 14) {
                errorElements.cpf.classList.add('hidden');
                cpfInput.classList.remove('border-red-500');
                cpfInput.classList.add('border-gray-300');
            } else if (value.length > 0) {
                errorElements.cpf.classList.remove('hidden');
                cpfInput.classList.add('border-red-500');
                cpfInput.classList.remove('border-gray-300');
            } else {
                errorElements.cpf.classList.add('hidden');
                cpfInput.classList.remove('border-red-500');
                cpfInput.classList.add('border-gray-300');
            }
        });
    }

    // Máscara para telefone
    if (phoneInput) {
        phoneInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) value = '(' + value;
            if (value.length > 3) value = value.substring(0, 3) + ') ' + value.substring(3);
            if (value.length > 10) value = value.substring(0, 10) + '-' + value.substring(10);
            e.target.value = value.substring(0, 15);

            // Validação simples de telefone
            if (value.length === 15) {
                errorElements.phone.classList.add('hidden');
                phoneInput.classList.remove('border-red-500');
                phoneInput.classList.add('border-gray-300');
            } else if (value.length > 0) {
                errorElements.phone.classList.remove('hidden');
                phoneInput.classList.add('border-red-500');
                phoneInput.classList.remove('border-gray-300');
            } else {
                errorElements.phone.classList.add('hidden');
                phoneInput.classList.remove('border-red-500');
                phoneInput.classList.add('border-gray-300');
            }
        });
    }

    // Máscara para CEP
    if (cepInput) {
        cepInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 5) value = value.substring(0, 5) + '-' + value.substring(5);
            e.target.value = value.substring(0, 9);

            // Validação simples de CEP
            if (value.length === 9) {
                errorElements.cep.classList.add('hidden');
                cepInput.classList.remove('border-red-500');
                cepInput.classList.add('border-gray-300');
            } else if (value.length > 0) {
                errorElements.cep.classList.remove('hidden');
                cepInput.classList.add('border-red-500');
                cepInput.classList.remove('border-gray-300');
            } else {
                errorElements.cep.classList.add('hidden');
                cepInput.classList.remove('border-red-500');
                cepInput.classList.add('border-gray-300');
            }
        });
    }

    // Validação de e-mail
    if (emailInput) {
        emailInput.addEventListener('input', function () {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.value)) {
                errorElements.email.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.email.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de força da senha
    if (passwordInput) {
        passwordInput.addEventListener('input', function () {
            const password = this.value;

            // Resetar indicadores
            strength1.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500');
            strength2.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500');
            strength3.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500');
            strength4.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500');

            if (password.length === 0) {
                document.getElementById('passwordHint').classList.add('hidden');
                errorElements.password.classList.add('hidden');
                return;
            }

            if (password.length < 8) {
                errorElements.password.classList.remove('hidden');
                document.getElementById('passwordHint').classList.add('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
                strength1.classList.add('bg-red-500');
                return;
            } else {
                errorElements.password.classList.add('hidden');
                document.getElementById('passwordHint').classList.remove('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }

            // Calcular força da senha
            let strength = 0;

            // Comprimento mínimo
            if (password.length >= 8) strength += 1;
            if (password.length >= 12) strength += 1;

            // Caracteres especiais
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 1;

            // Números
            if (/[0-9]/.test(password)) strength += 1;

            // Letras maiúsculas e minúsculas
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;

            // Atualizar indicadores visuais
            if (strength >= 1) strength1.classList.add('bg-red-500');
            if (strength >= 3) strength2.classList.add('bg-yellow-500');
            if (strength >= 4) strength3.classList.add('bg-yellow-500');
            if (strength >= 5) strength4.classList.add('bg-green-500');

            // Atualizar dica de senha
            if (strength <= 2) {
                document.getElementById('passwordHint').textContent = "Senha fraca - tente adicionar números e caracteres especiais";
                document.getElementById('passwordHint').classList.remove('text-green-500', 'text-yellow-500');
                document.getElementById('passwordHint').classList.add('text-red-500');
            } else if (strength === 3) {
                document.getElementById('passwordHint').textContent = "Senha média - boa, mas pode ser melhor";
                document.getElementById('passwordHint').classList.remove('text-green-500', 'text-red-500');
                document.getElementById('passwordHint').classList.add('text-yellow-500');
            } else {
                document.getElementById('passwordHint').textContent = "Senha forte - excelente!";
                document.getElementById('passwordHint').classList.remove('text-red-500', 'text-yellow-500');
                document.getElementById('passwordHint').classList.add('text-green-500');
            }

            // Verificar se as senhas coincidem
            if (confirmPasswordInput && confirmPasswordInput.value.length > 0) {
                if (password !== confirmPasswordInput.value) {
                    errorElements.confirmPassword.classList.remove('hidden');
                    confirmPasswordInput.classList.add('border-red-500');
                    confirmPasswordInput.classList.remove('border-gray-300');
                } else {
                    errorElements.confirmPassword.classList.add('hidden');
                    confirmPasswordInput.classList.remove('border-red-500');
                    confirmPasswordInput.classList.add('border-gray-300');
                }
            }
        });
    }

    // Verificar se as senhas coincidem
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function () {
            if (this.value.length > 0 && passwordInput && passwordInput.value.length > 0) {
                if (this.value !== passwordInput.value) {
                    errorElements.confirmPassword.classList.remove('hidden');
                    this.classList.add('border-red-500');
                    this.classList.remove('border-gray-300');
                } else {
                    errorElements.confirmPassword.classList.add('hidden');
                    this.classList.remove('border-red-500');
                    this.classList.add('border-gray-300');
                }
            } else {
                errorElements.confirmPassword.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de nome completo
    if (fullNameInput) {
        fullNameInput.addEventListener('input', function () {
            if (this.value.length < 3) {
                errorElements.fullName.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.fullName.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de data de nascimento
    if (birthDateInput) {
        birthDateInput.addEventListener('change', function () {
            if (!this.value) {
                errorElements.birthDate.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.birthDate.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de gênero
    if (genderInput) {
        genderInput.addEventListener('change', function () {
            if (!this.value) {
                errorElements.gender.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.gender.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de estado
    if (stateInput) {
        stateInput.addEventListener('change', function () {
            if (!this.value) {
                errorElements.state.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.state.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de cidade
    if (cityInput) {
        cityInput.addEventListener('input', function () {
            if (this.value.length < 2) {
                errorElements.city.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.city.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de rua
    if (streetInput) {
        streetInput.addEventListener('input', function () {
            if (this.value.length < 2) {
                errorElements.street.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.street.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de número
    if (numberInput) {
        numberInput.addEventListener('input', function () {
            if (!this.value) {
                errorElements.number.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                errorElements.number.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    }

    // Validação de termos
    if (termsInput) {
        termsInput.addEventListener('change', function () {
            if (!this.checked) {
                errorElements.terms.classList.remove('hidden');
            } else {
                errorElements.terms.classList.add('hidden');
            }
        });
    }

    // Envio do formulário
    // Removido o bloqueio do submit para permitir envio real ao backend

    // Fechar modal
    if (closeModal) {
        closeModal.addEventListener('click', function () {
            if (modalContent) {
                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-95', 'opacity-0');
            }
            setTimeout(() => {
                if (successModal) successModal.classList.add('hidden');
            }, 300);
        });
    }

    // Preencher automaticamente endereço ao digitar CEP
    if (cepInput) {
        cepInput.addEventListener('blur', function() {
            if (this.value.length === 9) {
                // Simular busca de CEP (em uma aplicação real, seria uma chamada API)
                setTimeout(() => {
                    if (streetInput) streetInput.value = "Rua Exemplo";
                    if (cityInput) cityInput.value = "São Paulo";
                    if (stateInput) stateInput.value = "SP";
                    if (numberInput) numberInput.focus();
                }, 500);
            }
        });
    }
});
