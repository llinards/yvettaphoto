<x-admin.auth title="Jauna parole">
  <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <flux:input name="email" type="email" label="E-pasts" :value="old('email', $request->email)" required autocomplete="email"/>
    <flux:input name="password" type="password" label="Jaunā parole" required autofocus autocomplete="new-password" viewable/>
    <flux:input name="password_confirmation" type="password" label="Jaunā parole vēlreiz" required autocomplete="new-password" viewable/>
    <flux:button type="submit" variant="primary" class="w-full">Saglabāt paroli</flux:button>
  </form>
</x-admin.auth>
