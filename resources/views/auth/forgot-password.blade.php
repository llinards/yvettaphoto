<x-admin.auth title="Jauna parole">
  <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
    @csrf
    <flux:input name="email" type="email" label="E-pasts" description="Uz to nosūtīsim saiti jaunas paroles izveidei." :value="old('email')" required autofocus autocomplete="email"/>
    <flux:button type="submit" variant="primary" class="w-full">Nosūtīt saiti</flux:button>
  </form>
  <flux:link :href="route('login')" variant="subtle" class="text-sm">Atpakaļ</flux:link>
</x-admin.auth>
