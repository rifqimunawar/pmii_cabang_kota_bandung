// // app/_layout.tsx
// import { Stack } from 'expo-router';
// import 'react-native-reanimated';

// export const unstable_settings = {
//   initialRouteName: '(tabs)',
// };

// export default function RootLayout() {
//   return (
//     <Stack>
//       <Stack.Screen name="(tabs)" options={{ headerShown: false }} />
//       <Stack.Screen name="modal" options={{ presentation: 'modal', title: 'Modal' }} />
//     </Stack>
//   );
// }
// app/_layout.tsx
import { Stack } from 'expo-router';
import { useEffect, useState } from 'react';

export default function RootLayout() {
  // Simulasi check auth status
  // Nanti ganti dengan real auth check (AsyncStorage, SecureStore, dll)
  const [isAuthenticated, setIsAuthenticated] = useState(false);

  return (
    <Stack
      screenOptions={{
        headerShown: false,
      }}
    >
      {/* Auth screens - tanpa tab bar */}
      <Stack.Screen 
        name="(auth)" 
        options={{
          headerShown: false,
        }}
      />
      
      {/* Main app dengan tabs */}
      <Stack.Screen 
        name="(tabs)" 
        options={{
          headerShown: false,
        }}
      />
      
      {/* Detail screens - tanpa tab bar */}
      <Stack.Screen 
        name="detail" 
        options={{
          headerShown: false,
          presentation: 'modal', // Muncul sebagai modal
        }}
      />
    </Stack>
  );
}