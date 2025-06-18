<div class="mb-4">
        <x-input-label for="numberkaQodobadaHashiiska" :value="__('Numberka Qodobada Hashiiska')" />
        <select name="numberkaQodobadaHashiiska" class="w-full border rounded-lg p-2">
            <option value="" selected>Choose Type</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>

            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
            <option value="16">16</option>
            <option value="17">17</option>
            <option value="18">18</option>
            <option value="19">19</option>
            <option value="20">20</option>
        </select>
        <x-input-error :messages="$errors->get('numberkaQodobadaHashiiska')" />
    </div>

        <div>
            <x-input-label for="QodobkaKowaad" :value="__('Qodobka Kowaad')" />
            <x-text-input id="QodobkaKowaad" name="QodobkaKowaad" type="text" class="w-full" value="{{ old('QodobkaKowaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaKowaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaLabaad" :value="__('Qodobka Labaad')" />
            <x-text-input id="QodobkaLabaad" name="QodobkaLabaad" type="text" class="w-full" value="{{ old('QodobkaLabaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaLabaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSaddexaad" :value="__('Qodobka Saddexaad')" />
            <x-text-input id="QodobkaSaddexaad" name="QodobkaSaddexaad" type="text" class="w-full" value="{{ old('QodobkaSaddexaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSaddexaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaAfaraad" :value="__('Qodobka Afaraad')" />
            <x-text-input id="QodobkaAfaraad" name="QodobkaAfaraad" type="text" class="w-full" value="{{ old('QodobkaAfaraad') }}" />
            <x-input-error :messages="$errors->get('QodobkaAfaraad')" />
        </div>

        <div>
            <x-input-label for="QodobkaShanaad" :value="__('Qodobka Shanaad')" />
            <x-text-input id="QodobkaShanaad" name="QodobkaShanaad" type="text" class="w-full" value="{{ old('QodobkaShanaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaShanaad')" />
        </div>


        <div>
            <x-input-label for="QodobkaLixaad" :value="__('Qodobka lixaad')" />
            <x-text-input id="QodobkaLixaad" name="QodobkaLixaad" type="text" class="w-full" value="{{ old('QodobkaLixaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaLixaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaTodobaad" :value="__('Qodobka Labaad')" />
            <x-text-input id="QodobkaTodobaad" name="QodobkaTodobaad" type="text" class="w-full" value="{{ old('QodobkaTodobaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaTodobaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSiddeedaad" :value="__('Qodobka Siddeedaad')" />
            <x-text-input id="QodobkaSiddeedaad" name="QodobkaSiddeedaad" type="text" class="w-full" value="{{ old('QodobkaSiddeedaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSiddeedaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSagaalaad" :value="__('Qodobka sagaalaad')" />
            <x-text-input id="QodobkaSagaalaad" name="QodobkaSagaalaad" type="text" class="w-full" value="{{ old('QodobkaSagaalaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSagaalaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaTobnaad" :value="__('Qodobka Tobnaad')" />
            <x-text-input id="QodobkaTobnaad" name="QodobkaTobnaad" type="text" class="w-full" value="{{ old('QodobkaTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaKowIyoTobnaad" :value="__('Qodobka Kow iyo Tobnaad')" />
            <x-text-input id="QodobkaKowIyoTobnaad" name="QodobkaKowIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaKowIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaKowIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaLaboIyoTobnaad" :value="__('Qodobka Labo iyo tobnaad')" />
            <x-text-input id="QodobkaLaboIyoTobnaad" name="QodobkaLaboIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaLaboIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaLaboIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSaddexIyoTobnaad" :value="__('Qodobka Saddex Iyo Tobnaad')" />
            <x-text-input id="QodobkaSaddexIyoTobnaad" name="QodobkaSaddexIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaSaddexIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSaddexIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaAfarIyoTobnaad" :value="__('Qodobka Afar Iyo Tobnaad')" />
            <x-text-input id="QodobkaAfarIyoTobnaad" name="QodobkaAfarIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaAfarIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaAfarIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaShanIyoTobnaad" :value="__('Qodobka Shan Iyo Tobnaad')" />
            <x-text-input id="QodobkaShanIyoTobnaad" name="QodobkaShanIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaShanIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaShanIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaLixIyoTobnaad" :value="__('Qodobka Lix Iyo Tobnaad')" />
            <x-text-input id="QodobkaLixIyoTobnaad" name="QodobkaLixIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaLixIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaLixIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaTodobIyoTobnaad" :value="__('Qodobka Todobo iyo Tobnaad')" />
            <x-text-input id="QodobkaTodobIyoTobnaad" name="QodobkaTodobIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaTodobIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaTodobIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSiddeedIyoTobnaad" :value="__('Qodobka Siddeed Iyo Tobnaad')" />
            <x-text-input id="QodobkaSiddeedIyoTobnaad" name="QodobkaSiddeedIyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaSiddeedIyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSiddeedIyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaSagaaliyoTobnaad" :value="__('Qodobka Sagaal Iyo Tobnaad')" />
            <x-text-input id="QodobkaSagaaliyoTobnaad" name="QodobkaSagaaliyoTobnaad" type="text" class="w-full" value="{{ old('QodobkaSagaaliyoTobnaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaSagaaliyoTobnaad')" />
        </div>

        <div>
            <x-input-label for="QodobkaLabaatanaad" :value="__('Qodobka Labaatanaad')" />
            <x-text-input id="QodobkaLabaatanaad" name="QodobkaLabaatanaad" type="text" class="w-full" value="{{ old('QodobkaLabaatanaad') }}" />
            <x-input-error :messages="$errors->get('QodobkaLabaatanaad')" />
        </div>