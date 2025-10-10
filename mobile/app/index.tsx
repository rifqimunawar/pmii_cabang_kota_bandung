// app/index.tsx
import { useEffect } from 'react';
import { useRouter } from 'expo-router';
import { View, ActivityIndicator, StyleSheet } from 'react-native';

export default function Index() {
  const router = useRouter();

  useEffect(() => {
    // Simulasi check auth status
    // Nanti ganti dengan real auth check dari AsyncStorage/SecureStore
    checkAuthStatus();
  }, []);

  const checkAuthStatus = async () => {
    try {
      // Simulasi loading
      await new Promise(resolve => setTimeout(resolve, 1000));
      
      // Check if user is logged in
      // const userToken = await AsyncStorage.getItem('userToken');
      const userToken = null; // Simulasi belum login
      
      if (userToken) {
        // User sudah login, ke main app
        router.replace('/(tabs)');
      } else {
        // User belum login, ke login screen
        router.replace('/(auth)/login');
      }
    } catch (error) {
      console.error('Auth check error:', error);
      router.replace('/(auth)/login');
    }
  };

  return (
    <View style={styles.container}>
      <ActivityIndicator size="large" color="#1976D2" />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#F5F7FA',
  },
});