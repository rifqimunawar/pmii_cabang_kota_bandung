// app/(tabs)/kalender.tsx
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, StatusBar } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { LinearGradient } from 'expo-linear-gradient';
import { MaterialIcons } from '@expo/vector-icons';
import { useState } from 'react';
import { Calendar, DateData } from 'react-native-calendars';

// Dummy Events Data
const eventsData: { [key: string]: Event[] } = {
  '2025-10-12': [
    {
      id: 1,
      title: 'Kajian Rutin PMII',
      time: '19:00 - 21:00',
      location: 'Sekretariat PMII',
      category: 'Kajian',
      description: 'Kajian rutin bulanan membahas isu-isu terkini',
    },
  ],
  '2025-10-15': [
    {
      id: 2,
      title: 'Rapat Koordinasi Komisariat',
      time: '14:00 - 16:00',
      location: 'Aula Kampus',
      category: 'Rapat',
      description: 'Koordinasi program kerja komisariat se-Bandung',
    },
  ],
  '2025-10-18': [
    {
      id: 3,
      title: 'Webinar Nasional',
      time: '09:00 - 12:00',
      location: 'Online (Zoom)',
      category: 'Webinar',
      description: 'Webinar: "Peran Generasi Muda dalam Membangun Indonesia"',
    },
    {
      id: 4,
      title: 'Diskusi Buku',
      time: '19:00 - 21:00',
      location: 'Perpustakaan',
      category: 'Diskusi',
      description: 'Bedah buku terbaru tentang pemikiran Islam kontemporer',
    },
  ],
  '2025-10-20': [
    {
      id: 5,
      title: 'Bakti Sosial',
      time: '08:00 - 15:00',
      location: 'Desa Cibiru',
      category: 'Sosial',
      description: 'Kegiatan bakti sosial dan santunan anak yatim',
    },
  ],
  '2025-10-25': [
    {
      id: 6,
      title: 'Training Kader Muda',
      time: '08:00 - 17:00',
      location: 'Villa Istana Bunga',
      category: 'Training',
      description: 'Pelatihan leadership untuk kader muda PMII',
    },
  ],
  '2025-10-28': [
    {
      id: 7,
      title: 'Peringatan Hari Sumpah Pemuda',
      time: '10:00 - 14:00',
      location: 'Gedung Sate',
      category: 'Peringatan',
      description: 'Upacara dan diskusi panel peringatan Sumpah Pemuda',
    },
  ],
};

interface Event {
  id: number;
  title: string;
  time: string;
  location: string;
  category: string;
  description: string;
}

const categoryColors: { [key: string]: string } = {
  Kajian: '#1976D2',
  Rapat: '#E57373',
  Webinar: '#81C784',
  Diskusi: '#FFB74D',
  Sosial: '#9575CD',
  Training: '#4FC3F7',
  Peringatan: '#FF8A65',
};

export default function Kalender() {
  const [selectedDate, setSelectedDate] = useState('');
  const [selectedEvents, setSelectedEvents] = useState<Event[]>([]);

  // Create marked dates object
  const markedDates: any = {};
  Object.keys(eventsData).forEach(date => {
    markedDates[date] = {
      marked: true,
      dotColor: '#1976D2',
      selected: date === selectedDate,
      selectedColor: date === selectedDate ? '#1976D2' : undefined,
    };
  });

  const handleDayPress = (day: DateData) => {
    setSelectedDate(day.dateString);
    setSelectedEvents(eventsData[day.dateString] || []);
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    const options: Intl.DateTimeFormatOptions = { 
      weekday: 'long',
      day: 'numeric', 
      month: 'long', 
      year: 'numeric' 
    };
    return date.toLocaleDateString('id-ID', options);
  };

  const totalEvents = Object.values(eventsData).reduce((acc, events) => acc + events.length, 0);

  return (
    <SafeAreaView style={styles.container} edges={['top']}>
      <StatusBar barStyle="light-content" />
      
      {/* Header dengan Gradient */}
      <LinearGradient
        colors={['#1976D2', '#64B5F6']}
        style={styles.header}
      >
        <Text style={styles.headerTitle}>Kalender Kegiatan</Text>
        <Text style={styles.headerSubtitle}>Jadwal & Event PMII Bandung</Text>
        
        {/* Stats */}
        <View style={styles.statsContainer}>
          <View style={styles.statItem}>
            <MaterialIcons name="event" size={20} color="#fff" />
            <Text style={styles.statValue}>{totalEvents}</Text>
            <Text style={styles.statLabel}>Total Event</Text>
          </View>
          <View style={styles.statDivider} />
          <View style={styles.statItem}>
            <MaterialIcons name="today" size={20} color="#fff" />
            <Text style={styles.statValue}>{Object.keys(eventsData).length}</Text>
            <Text style={styles.statLabel}>Hari Event</Text>
          </View>
        </View>
      </LinearGradient>

      <ScrollView showsVerticalScrollIndicator={false}>
        {/* Calendar */}
        <View style={styles.calendarContainer}>
          <Calendar
            current={'2025-10-10'}
            markedDates={markedDates}
            onDayPress={handleDayPress}
            theme={{
              backgroundColor: '#ffffff',
              calendarBackground: '#ffffff',
              textSectionTitleColor: '#666',
              selectedDayBackgroundColor: '#1976D2',
              selectedDayTextColor: '#ffffff',
              todayTextColor: '#1976D2',
              dayTextColor: '#333',
              textDisabledColor: '#d9d9d9',
              dotColor: '#1976D2',
              selectedDotColor: '#ffffff',
              arrowColor: '#1976D2',
              monthTextColor: '#333',
              textMonthFontWeight: 'bold',
              textDayFontSize: 14,
              textMonthFontSize: 18,
              textDayHeaderFontSize: 12,
            }}
            style={styles.calendar}
          />
        </View>

        {/* Legend */}
        <View style={styles.legendContainer}>
          <View style={styles.legendItem}>
            <View style={[styles.legendDot, { backgroundColor: '#1976D2' }]} />
            <Text style={styles.legendText}>Ada Event</Text>
          </View>
          <View style={styles.legendItem}>
            <View style={[styles.legendDot, { backgroundColor: '#E3F2FD', borderWidth: 1, borderColor: '#1976D2' }]} />
            <Text style={styles.legendText}>Tanggal Dipilih</Text>
          </View>
        </View>

        {/* Selected Date Info */}
        {selectedDate ? (
          <View style={styles.selectedDateContainer}>
            <View style={styles.selectedDateHeader}>
              <MaterialIcons name="event-note" size={24} color="#1976D2" />
              <Text style={styles.selectedDateText}>{formatDate(selectedDate)}</Text>
            </View>
            
            {selectedEvents.length > 0 ? (
              <View style={styles.eventsContainer}>
                {selectedEvents.map((event) => (
                  <View key={event.id} style={styles.eventCard}>
                    <View style={styles.eventHeader}>
                      <View style={[styles.categoryIndicator, { backgroundColor: categoryColors[event.category] }]} />
                      <View style={styles.eventHeaderContent}>
                        <Text style={styles.eventTitle}>{event.title}</Text>
                        <View style={styles.categoryBadge}>
                          <Text style={[styles.categoryBadgeText, { color: categoryColors[event.category] }]}>
                            {event.category}
                          </Text>
                        </View>
                      </View>
                    </View>
                    
                    <View style={styles.eventDetails}>
                      <View style={styles.eventDetailRow}>
                        <MaterialIcons name="access-time" size={16} color="#666" />
                        <Text style={styles.eventDetailText}>{event.time}</Text>
                      </View>
                      <View style={styles.eventDetailRow}>
                        <MaterialIcons name="location-on" size={16} color="#666" />
                        <Text style={styles.eventDetailText}>{event.location}</Text>
                      </View>
                    </View>
                    
                    <Text style={styles.eventDescription}>{event.description}</Text>
                    
                    <TouchableOpacity style={styles.detailButton}>
                      <Text style={styles.detailButtonText}>Lihat Detail</Text>
                      <MaterialIcons name="arrow-forward" size={16} color="#1976D2" />
                    </TouchableOpacity>
                  </View>
                ))}
              </View>
            ) : (
              <View style={styles.noEventContainer}>
                <MaterialIcons name="event-busy" size={48} color="#ccc" />
                <Text style={styles.noEventText}>Tidak ada event</Text>
                <Text style={styles.noEventSubtext}>Tidak ada kegiatan pada tanggal ini</Text>
              </View>
            )}
          </View>
        ) : (
          <View style={styles.instructionContainer}>
            <MaterialIcons name="touch-app" size={48} color="#1976D2" />
            <Text style={styles.instructionText}>Pilih tanggal untuk melihat event</Text>
            <Text style={styles.instructionSubtext}>Tanggal dengan titik biru memiliki kegiatan</Text>
          </View>
        )}

        {/* Upcoming Events */}
        <View style={styles.upcomingSection}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Event Mendatang</Text>
            <MaterialIcons name="arrow-forward" size={20} color="#666" />
          </View>
          
          {Object.entries(eventsData).slice(0, 3).map(([date, events]) => (
            <TouchableOpacity
              key={date}
              style={styles.upcomingCard}
              onPress={() => handleDayPress({ dateString: date } as DateData)}
            >
              <View style={styles.upcomingDate}>
                <Text style={styles.upcomingDay}>{new Date(date).getDate()}</Text>
                <Text style={styles.upcomingMonth}>
                  {new Date(date).toLocaleDateString('id-ID', { month: 'short' })}
                </Text>
              </View>
              <View style={styles.upcomingContent}>
                <Text style={styles.upcomingTitle}>{events[0].title}</Text>
                <View style={styles.upcomingMeta}>
                  <MaterialIcons name="access-time" size={14} color="#999" />
                  <Text style={styles.upcomingTime}>{events[0].time}</Text>
                </View>
                {events.length > 1 && (
                  <Text style={styles.moreEvents}>+{events.length - 1} event lainnya</Text>
                )}
              </View>
              <MaterialIcons name="chevron-right" size={24} color="#ccc" />
            </TouchableOpacity>
          ))}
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
    marginBottom: 16,
  },
  statsContainer: {
    flexDirection: 'row',
    backgroundColor: 'rgba(255,255,255,0.2)',
    borderRadius: 16,
    padding: 16,
    alignItems: 'center',
    justifyContent: 'space-around',
  },
  statItem: {
    alignItems: 'center',
    flex: 1,
  },
  statValue: {
    color: '#fff',
    fontSize: 24,
    fontWeight: 'bold',
    marginTop: 8,
  },
  statLabel: {
    color: '#fff',
    fontSize: 12,
    marginTop: 4,
    opacity: 0.9,
  },
  statDivider: {
    width: 1,
    height: 40,
    backgroundColor: 'rgba(255,255,255,0.3)',
  },
  calendarContainer: {
    marginHorizontal: 20,
    marginTop: 20,
    backgroundColor: '#fff',
    borderRadius: 16,
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  calendar: {
    borderRadius: 16,
    padding: 10,
  },
  legendContainer: {
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    marginTop: 16,
    gap: 24,
  },
  legendItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  legendDot: {
    width: 8,
    height: 8,
    borderRadius: 4,
  },
  legendText: {
    fontSize: 12,
    color: '#666',
  },
  selectedDateContainer: {
    marginHorizontal: 20,
    marginTop: 20,
  },
  selectedDateHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    marginBottom: 16,
  },
  selectedDateText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
  },
  eventsContainer: {
    gap: 12,
  },
  eventCard: {
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  eventHeader: {
    flexDirection: 'row',
    marginBottom: 12,
  },
  categoryIndicator: {
    width: 4,
    borderRadius: 2,
    marginRight: 12,
  },
  eventHeaderContent: {
    flex: 1,
  },
  eventTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 6,
  },
  categoryBadge: {
    backgroundColor: '#F5F5F5',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 8,
    alignSelf: 'flex-start',
  },
  categoryBadgeText: {
    fontSize: 11,
    fontWeight: '600',
  },
  eventDetails: {
    gap: 8,
    marginBottom: 12,
  },
  eventDetailRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  eventDetailText: {
    fontSize: 14,
    color: '#666',
  },
  eventDescription: {
    fontSize: 13,
    color: '#999',
    lineHeight: 20,
    marginBottom: 12,
  },
  detailButton: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#E3F2FD',
    paddingVertical: 10,
    borderRadius: 10,
    gap: 6,
  },
  detailButtonText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#1976D2',
  },
  noEventContainer: {
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 40,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  noEventText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#999',
    marginTop: 12,
  },
  noEventSubtext: {
    fontSize: 13,
    color: '#ccc',
    marginTop: 4,
  },
  instructionContainer: {
    marginHorizontal: 20,
    marginTop: 20,
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 40,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  instructionText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#1976D2',
    marginTop: 16,
  },
  instructionSubtext: {
    fontSize: 13,
    color: '#999',
    marginTop: 8,
    textAlign: 'center',
  },
  upcomingSection: {
    marginHorizontal: 20,
    marginTop: 24,
  },
  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
  },
  upcomingCard: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 12,
    marginBottom: 8,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.05,
    shadowRadius: 4,
    elevation: 2,
  },
  upcomingDate: {
    width: 50,
    alignItems: 'center',
    marginRight: 12,
  },
  upcomingDay: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#1976D2',
  },
  upcomingMonth: {
    fontSize: 12,
    color: '#666',
    textTransform: 'uppercase',
  },
  upcomingContent: {
    flex: 1,
  },
  upcomingTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#333',
    marginBottom: 4,
  },
  upcomingMeta: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  upcomingTime: {
    fontSize: 12,
    color: '#999',
  },
  moreEvents: {
    fontSize: 11,
    color: '#1976D2',
    marginTop: 4,
    fontWeight: '500',
  },
  bottomSpacing: {
    height: 20,
  },
});