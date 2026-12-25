<x-admin.auth title="Pieslēgties">
  <form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf
    <flux:input name="email" type="email" label="E-pasts" :value="old('email')" required autofocus autocomplete="email"/>
    <flux:input name="password" type="password" label="Parole" required autocomplete="current-password" viewable/>
    <flux:checkbox name="remember" label="Atcerēties mani"/>
    <flux:button type="submit" variant="primary" class="w-full">Pieslēgties</flux:button>
  </form>
  <flux:link :href="route('password.request')" variant="subtle" class="text-sm">Aizmirsi paroli?</flux:link>
</x-admin.auth>
