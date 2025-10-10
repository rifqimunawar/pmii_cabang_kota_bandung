// app/(tabs)/pengaturan.tsx
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, StatusBar, Switch, Alert } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { LinearGradient } from 'expo-linear-gradient';
import { MaterialIcons } from '@expo/vector-icons';
import { useState } from 'react';

export default function Pengaturan() {
  const [notificationEnabled, setNotificationEnabled] = useState(true);
  const [darkModeEnabled, setDarkModeEnabled] = useState(false);
  const [autoDownloadEnabled, setAutoDownloadEnabled] = useState(false);

  const handleLogout = () => {
    Alert.alert(
      'Keluar',
      'Apakah Anda yakin ingin keluar dari aplikasi?',
      [
        { text: 'Batal', style: 'cancel' },
        { text: 'Keluar', style: 'destructive', onPress: () => console.log('Logout') },
      ]
    );
  };

  const handleDeleteAccount = () => {
    Alert.alert(
      'Hapus Akun',
      'Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus permanen.',
      [
        { text: 'Batal', style: 'cancel' },
        { text: 'Hapus', style: 'destructive', onPress: () => console.log('Delete account') },
      ]
    );
  };

  return (
    <SafeAreaView style={styles.container} edges={['top']}>
      <StatusBar barStyle="light-content" />
      
      {/* Header dengan Gradient */}
      <LinearGradient
        colors={['#1976D2', '#64B5F6']}
        style={styles.header}
      >
        <Text style={styles.headerTitle}>Pengaturan</Text>
        <Text style={styles.headerSubtitle}>Kelola preferensi aplikasi</Text>
      </LinearGradient>

      <ScrollView showsVerticalScrollIndicator={false}>
        {/* Profile Section */}
        <View style={styles.profileSection}>
          <View style={styles.profileCard}>
            <View style={styles.avatarContainer}>
              <LinearGradient
                colors={['#1976D2', '#64B5F6']}
                style={styles.avatar}
              >
                <Text style={styles.avatarText}>AF</Text>
              </LinearGradient>
              <TouchableOpacity style={styles.editAvatarButton}>
                <MaterialIcons name="camera-alt" size={16} color="#fff" />
              </TouchableOpacity>
            </View>
            <View style={styles.profileInfo}>
              <Text style={styles.profileName}>Ahmad Fauzi</Text>
              <Text style={styles.profileEmail}>ahmad.fauzi@pmii.or.id</Text>
              <View style={styles.memberBadge}>
                <MaterialIcons name="verified" size={14} color="#1976D2" />
                <Text style={styles.memberText}>Anggota Aktif</Text>
              </View>
            </View>
            <TouchableOpacity style={styles.editProfileButton}>
              <MaterialIcons name="edit" size={20} color="#1976D2" />
            </TouchableOpacity>
          </View>
        </View>

        {/* Account Settings */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Akun</Text>
          
          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="person-outline" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Informasi Pribadi</Text>
              <Text style={styles.menuDescription}>Ubah nama, email, dan info lainnya</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="lock-outline" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Keamanan</Text>
              <Text style={styles.menuDescription}>Password, verifikasi 2 langkah</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="card-membership" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Keanggotaan</Text>
              <Text style={styles.menuDescription}>Status dan riwayat keanggotaan</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* Preferences */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Preferensi</Text>
          
          <View style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="chevron-right" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Notifikasi</Text>
              <Text style={styles.menuDescription}>Terima pemberitahuan event & artikel</Text>
            </View>
            <Switch
              value={notificationEnabled}
              onValueChange={setNotificationEnabled}
              trackColor={{ false: '#E0E0E0', true: '#64B5F6' }}
              thumbColor={notificationEnabled ? '#1976D2' : '#f4f3f4'}
            />
          </View>

          <View style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="dark-mode" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Mode Gelap</Text>
              <Text style={styles.menuDescription}>Tampilan dengan tema gelap</Text>
            </View>
            <Switch
              value={darkModeEnabled}
              onValueChange={setDarkModeEnabled}
              trackColor={{ false: '#E0E0E0', true: '#64B5F6' }}
              thumbColor={darkModeEnabled ? '#1976D2' : '#f4f3f4'}
            />
          </View>

          <View style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="download" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Auto Download</Text>
              <Text style={styles.menuDescription}>Download otomatis e-book baru</Text>
            </View>
            <Switch
              value={autoDownloadEnabled}
              onValueChange={setAutoDownloadEnabled}
              trackColor={{ false: '#E0E0E0', true: '#64B5F6' }}
              thumbColor={autoDownloadEnabled ? '#1976D2' : '#f4f3f4'}
            />
          </View>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="language" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Bahasa</Text>
              <Text style={styles.menuDescription}>Bahasa Indonesia</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* Content */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Konten</Text>
          
          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="bookmark-outline" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Tersimpan</Text>
              <Text style={styles.menuDescription}>E-book dan artikel yang disimpan</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="history" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Riwayat Bacaan</Text>
              <Text style={styles.menuDescription}>Lihat riwayat bacaan Anda</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="storage" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Kelola Penyimpanan</Text>
              <Text style={styles.menuDescription}>125 MB digunakan dari 500 MB</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* Support */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Bantuan & Dukungan</Text>
          
          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="help-outline" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Pusat Bantuan</Text>
              <Text style={styles.menuDescription}>FAQ dan panduan penggunaan</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="chevron-right" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Kirim Feedback</Text>
              <Text style={styles.menuDescription}>Bantu kami meningkatkan aplikasi</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="bug-report" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Laporkan Masalah</Text>
              <Text style={styles.menuDescription}>Laporkan bug atau error</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* About */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Tentang</Text>
          
          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="info-outline" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Tentang Aplikasi</Text>
              <Text style={styles.menuDescription}>Versi 1.0.0</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="description" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Syarat & Ketentuan</Text>
              <Text style={styles.menuDescription}>Baca syarat penggunaan</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem}>
            <View style={styles.menuIconContainer}>
              <MaterialIcons name="privacy-tip" size={24} color="#1976D2" />
            </View>
            <View style={styles.menuContent}>
              <Text style={styles.menuLabel}>Kebijakan Privasi</Text>
              <Text style={styles.menuDescription}>Bagaimana kami melindungi data Anda</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* Danger Zone */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Zona Bahaya</Text>
          
          <TouchableOpacity style={styles.menuItem} onPress={handleLogout}>
            <View style={[styles.menuIconContainer, { backgroundColor: '#FFF3E0' }]}>
              <MaterialIcons name="logout" size={24} color="#FF8A65" />
            </View>
            <View style={styles.menuContent}>
              <Text style={[styles.menuLabel, { color: '#FF8A65' }]}>Keluar</Text>
              <Text style={styles.menuDescription}>Keluar dari akun Anda</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>

          <TouchableOpacity style={styles.menuItem} onPress={handleDeleteAccount}>
            <View style={[styles.menuIconContainer, { backgroundColor: '#FFEBEE' }]}>
              <MaterialIcons name="delete-forever" size={24} color="#E57373" />
            </View>
            <View style={styles.menuContent}>
              <Text style={[styles.menuLabel, { color: '#E57373' }]}>Hapus Akun</Text>
              <Text style={styles.menuDescription}>Hapus akun secara permanen</Text>
            </View>
            <MaterialIcons name="chevron-right" size={24} color="#ccc" />
          </TouchableOpacity>
        </View>

        {/* Footer */}
        <View style={styles.footer}>
          <Text style={styles.footerText}>PC PMII Kota Bandung</Text>
          <Text style={styles.footerSubtext}>© 2025 All rights reserved</Text>
          <View style={styles.socialContainer}>
            <TouchableOpacity style={styles.socialButton}>
              <MaterialIcons name="language" size={20} color="#1976D2" />
            </TouchableOpacity>
            <TouchableOpacity style={styles.socialButton}>
              <MaterialIcons name="mail" size={20} color="#1976D2" />
            </TouchableOpacity>
            <TouchableOpacity style={styles.socialButton}>
              <MaterialIcons name="phone" size={20} color="#1976D2" />
            </TouchableOpacity>
          </View>
        </View>

        <View style={styles.bottomSpacing} />
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#F5F7FA',
  },
  header: {
    paddingHorizontal: 20,
    paddingTop: 20,
    paddingBottom: 24,
    borderBottomLeftRadius: 30,
    borderBottomRightRadius: 30,
  },
  headerTitle: {
    color: '#fff',
    fontSize: 24,
    fontWeight: 'bold',
    marginBottom: 4,
  },
  headerSubtitle: {
    color: '#fff',
    fontSize: 14,
    opacity: 0.9,
  },
  profileSection: {
    paddingHorizontal: 20,
    marginTop: 20,
  },
  profileCard: {
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  avatarContainer: {
    position: 'relative',
    marginRight: 16,
  },
  avatar: {
    width: 64,
    height: 64,
    borderRadius: 32,
    justifyContent: 'center',
    alignItems: 'center',
  },
  avatarText: {
    color: '#fff',
    fontSize: 24,
    fontWeight: 'bold',
  },
  editAvatarButton: {
    position: 'absolute',
    bottom: 0,
    right: 0,
    backgroundColor: '#1976D2',
    width: 24,
    height: 24,
    borderRadius: 12,
    justifyContent: 'center',
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#fff',
  },
  profileInfo: {
    flex: 1,
  },
  profileName: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 4,
  },
  profileEmail: {
    fontSize: 13,
    color: '#666',
    marginBottom: 8,
  },
  memberBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#E3F2FD',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 8,
    alignSelf: 'flex-start',
    gap: 4,
  },
  memberText: {
    fontSize: 11,
    color: '#1976D2',
    fontWeight: '600',
  },
  editProfileButton: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: '#E3F2FD',
    justifyContent: 'center',
    alignItems: 'center',
  },
  section: {
    marginTop: 24,
    paddingHorizontal: 20,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 12,
    marginLeft: 4,
  },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginBottom: 8,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.03,
    shadowRadius: 4,
    elevation: 2,
  },
  menuIconContainer: {
    width: 44,
    height: 44,
    borderRadius: 12,
    backgroundColor: '#E3F2FD',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  menuContent: {
    flex: 1,
  },
  menuLabel: {
    fontSize: 15,
    fontWeight: '600',
    color: '#333',
    marginBottom: 2,
  },
  menuDescription: {
    fontSize: 12,
    color: '#999',
  },
  footer: {
    marginTop: 32,
    paddingHorizontal: 20,
    alignItems: 'center',
  },
  footerText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#333',
    marginBottom: 4,
  },
  footerSubtext: {
    fontSize: 12,
    color: '#999',
    marginBottom: 16,
  },
  socialContainer: {
    flexDirection: 'row',
    gap: 12,
  },
  socialButton: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: '#E3F2FD',
    justifyContent: 'center',
    alignItems: 'center',
  },
  bottomSpacing: {
    height: 32,
  },
});